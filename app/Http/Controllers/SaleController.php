<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaleRequest;
use App\Models\Purchase;
use App\Models\Sale;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class SaleController extends Controller
{
    protected $whatsappService;

    public function __construct(WhatsAppService $whatsappService)
    {
        $this->whatsappService = $whatsappService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $query = Sale::with('purchase');

            // Search functionality
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('customer_name', 'like', "%{$search}%")
                        ->orWhere('customer_mobile', 'like', "%{$search}%")
                        ->orWhere('mobile_model', 'like', "%{$search}%")
                        ->orWhere('imei_no', 'like', "%{$search}%")
                        ->orWhere('invoice_no', 'like', "%{$search}%");
                });
            }

            // Filter by date range
            if ($request->filled('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }

            if ($request->filled('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }

            $sales = $query->orderBy('created_at', 'desc')->paginate(15);

            return view('sales.index', compact('sales'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to load sales: ' . $e->getMessage()]);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $invoiceNo = Sale::generateInvoiceNumber();
        $unsoldPurchases = Purchase::getUnsoldForDropdown();
        return view('sales.create', compact('invoiceNo', 'unsoldPurchases'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SaleRequest $request)
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();
            $data['invoice_no'] = Sale::generateInvoiceNumber();

            // Handle linked purchase
            if (!empty($data['purchase_id'])) {
                $purchase = Purchase::findOrFail($data['purchase_id']);

                // Copy purchase details
                $data['purchase_price'] = $purchase->purchase_price;
                $data['profit_loss']    = (float) $data['sell_price'] - (float) $purchase->purchase_price;

                // Mark purchase as sold
                $purchase->update([
                    'is_sold' => true,
                    'sold_at' => now(),
                ]);
            } else {
                $data['purchase_id']    = null;
                $data['purchase_price'] = null;
                $data['profit_loss']    = null;
            }

            // Handle file uploads
            if ($request->hasFile('invoice_bill_photo')) {
                $data['invoice_bill_photo'] = $request->file('invoice_bill_photo')->store('invoice_bills', 'public');
            }

            $sale = Sale::create($data);

            DB::commit();

            // Generate and send bill
            $this->generateAndSendBill($sale);

            return redirect()->route('sales.index')
                ->with('success', 'Sale created successfully! Bill has been generated and saved.');
        } catch (\Exception $e) {
            DB::rollBack();

            // Clean up uploaded files on error
            if (isset($data['invoice_bill_photo'])) Storage::disk('public')->delete($data['invoice_bill_photo']);

            return back()->withErrors(['error' => 'Failed to create sale: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Sale $sale)
    {
        $sale->load('purchase');
        return view('sales.show', compact('sale'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sale $sale)
    {
        $sale->load('purchase');
        // Include currently linked purchase in the dropdown + all other unsold
        $unsoldPurchases = Purchase::unsold()->get(['id', 'invoice_no', 'mobile_model', 'imei_no', 'purchase_price', 'customer_name']);
        // If this sale already has a linked purchase, add it even though it is sold
        if ($sale->purchase_id && $sale->purchase) {
            $alreadyLinked = $sale->purchase;
            if ($unsoldPurchases->where('id', $alreadyLinked->id)->isEmpty()) {
                $unsoldPurchases->prepend($alreadyLinked);
            }
        }
        return view('sales.edit', compact('sale', 'unsoldPurchases'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SaleRequest $request, Sale $sale)
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();
            $oldInvoicePhoto = $sale->invoice_bill_photo;
            $oldPurchaseId   = $sale->purchase_id;

            // Handle purchase link change
            $newPurchaseId = !empty($data['purchase_id']) ? (int) $data['purchase_id'] : null;

            if ($newPurchaseId !== $oldPurchaseId) {
                // Un-mark old purchase as sold (restore to inventory)
                if ($oldPurchaseId) {
                    Purchase::where('id', $oldPurchaseId)->update(['is_sold' => false, 'sold_at' => null]);
                }

                // Mark new purchase as sold
                if ($newPurchaseId) {
                    $newPurchase = Purchase::findOrFail($newPurchaseId);
                    $data['purchase_price'] = $newPurchase->purchase_price;
                    $data['profit_loss']    = (float) $data['sell_price'] - (float) $newPurchase->purchase_price;
                    $newPurchase->update(['is_sold' => true, 'sold_at' => now()]);
                } else {
                    $data['purchase_id']    = null;
                    $data['purchase_price'] = null;
                    $data['profit_loss']    = null;
                }
            } else {
                // Same purchase — recalculate profit/loss from sell price change
                if ($newPurchaseId) {
                    $data['profit_loss'] = (float) $data['sell_price'] - (float) $sale->purchase_price;
                }
            }

            // Handle file uploads
            if ($request->hasFile('invoice_bill_photo')) {
                $data['invoice_bill_photo'] = $request->file('invoice_bill_photo')->store('invoice_bills', 'public');
            }

            $sale->update($data);

            // Delete old file
            if ($oldInvoicePhoto && isset($data['invoice_bill_photo']) && $oldInvoicePhoto !== $data['invoice_bill_photo']) {
                Storage::disk('public')->delete($oldInvoicePhoto);
            }

            DB::commit();

            return redirect()->route('sales.index')
                ->with('success', 'Sale updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error' => 'Failed to update sale: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sale $sale)
    {
        try {
            DB::beginTransaction();

            // Restore linked purchase to inventory
            if ($sale->purchase_id) {
                Purchase::where('id', $sale->purchase_id)->update(['is_sold' => false, 'sold_at' => null]);
            }

            // Delete associated files
            if ($sale->invoice_bill_photo) Storage::disk('public')->delete($sale->invoice_bill_photo);

            $sale->delete();

            DB::commit();

            return redirect()->route('sales.index')
                ->with('success', 'Sale deleted successfully! Mobile restored to inventory.');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error' => 'Failed to delete sale: ' . $e->getMessage()]);
        }
    }

    /**
     * Return purchase details as JSON for AJAX autofill.
     */
    public function getPurchaseInfo(Purchase $purchase)
    {
        return response()->json([
            'id'             => $purchase->id,
            'invoice_no'     => $purchase->invoice_no,
            'mobile_model'   => $purchase->mobile_model,
            'imei_no'        => $purchase->imei_no,
            'purchase_price' => $purchase->purchase_price,
            'customer_name'  => $purchase->customer_name,
            'is_sold'        => $purchase->is_sold,
        ]);
    }

    /**
     * Generate and download bill PDF
     */
    public function generateBill(Sale $sale)
    {
        try {
            $sale->load('purchase');
            $pdf = PDF::loadView('sales.bill', compact('sale'));

            return $pdf->download('sale_bill_' . $sale->invoice_no . '.pdf');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to generate bill: ' . $e->getMessage()]);
        }
    }

    /**
     * Generate bill and send via WhatsApp
     */
    private function generateAndSendBill(Sale $sale)
    {
        try {
            $sale->load('purchase');
            $pdf = PDF::loadView('sales.bill', compact('sale'));
            $pdfPath = storage_path('app/public/bills/sale_bill_' . $sale->invoice_no . '.pdf');

            // Ensure directory exists
            if (!file_exists(dirname($pdfPath))) {
                mkdir(dirname($pdfPath), 0755, true);
            }

            // Save PDF
            $pdf->save($pdfPath);

            // Send via WhatsApp if configured
            if ($this->whatsappService->isConfigured()) {
                $caption = "Sale Bill for Invoice: {$sale->invoice_no}\nCustomer: {$sale->customer_name}\nAmount: ₹" . number_format($sale->sell_price, 2);

                $sent = $this->whatsappService->sendDocument(
                    $sale->customer_mobile,
                    $pdfPath,
                    $caption
                );

                if ($sent) {
                    Log::info('Bill sent via WhatsApp successfully', [
                        'sale_id'        => $sale->id,
                        'invoice_no'     => $sale->invoice_no,
                        'customer_phone' => $sale->customer_mobile
                    ]);
                } else {
                    Log::warning('Failed to send bill via WhatsApp', [
                        'sale_id'        => $sale->id,
                        'invoice_no'     => $sale->invoice_no,
                        'customer_phone' => $sale->customer_mobile
                    ]);
                }
            } else {
                Log::info('WhatsApp not configured, bill saved locally', [
                    'sale_id'    => $sale->id,
                    'invoice_no' => $sale->invoice_no,
                    'file_path'  => $pdfPath
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Failed to generate and send bill: ' . $e->getMessage(), [
                'sale_id'    => $sale->id,
                'invoice_no' => $sale->invoice_no
            ]);
        }
    }

    /**
     * Send bill via WhatsApp manually
     */
    public function sendBillViaWhatsApp(Sale $sale)
    {
        try {

            if (!$this->whatsappService->isConfigured()) {
                return back()->withErrors(['error' => 'WhatsApp service is not configured. Please check your configuration.']);
            }

            $pdfPath = storage_path('app/public/bills/sale_bill_' . $sale->invoice_no . '.pdf');

            if (!file_exists($pdfPath)) {
                // Generate PDF if it doesn't exist
                $sale->load('purchase');
                $pdf = PDF::loadView('sales.bill', compact('sale'));
                $pdf->save($pdfPath);
            }

            $caption = "Sale Bill for Invoice: {$sale->invoice_no}\nCustomer: {$sale->customer_name}\nAmount: ₹" . number_format($sale->sell_price, 2);

            $sent = $this->whatsappService->sendDocument(
                $sale->customer_mobile,
                $pdfPath,
                $caption
            );

            if ($sent) {
                return back()->with('success', 'Bill sent via WhatsApp successfully!');
            } else {
                return back()->withErrors(['error' => 'Failed to send bill via WhatsApp. Please try again.']);
            }
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to send bill: ' . $e->getMessage()]);
        }
    }
}
