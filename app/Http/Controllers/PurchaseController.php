<?php

namespace App\Http\Controllers;

use App\Http\Requests\PurchaseRequest;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PurchaseController extends Controller
{
    /**
     * Display a listing of purchases
     */
    public function index(Request $request)
    {
        try {
            $query = Purchase::query();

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

            $purchases = $query->orderBy('created_at', 'desc')->paginate(15);

            return view('purchases.index', compact('purchases'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to load purchases: ' . $e->getMessage()]);
        }
    }

    /**
     * Show the form for creating a new purchase
     */
    public function create()
    {
        $invoiceNo = Purchase::generateInvoiceNumber();
        return view('purchases.create', compact('invoiceNo'));
    }

    /**
     * Store a newly created purchase
     */
    public function store(PurchaseRequest $request)
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();
            $data['invoice_no'] = Purchase::generateInvoiceNumber();

            // Handle file uploads
            if ($request->hasFile('id_proof_front')) {
                $data['id_proof_front'] = $request->file('id_proof_front')->store('id_proofs', 'public');
            }

            if ($request->hasFile('id_proof_back')) {
                $data['id_proof_back'] = $request->file('id_proof_back')->store('id_proofs', 'public');
            }

            if ($request->hasFile('invoice_bill_photo')) {
                $data['invoice_bill_photo'] = $request->file('invoice_bill_photo')->store('invoice_bills', 'public');
            }

            if ($request->hasFile('live_photo')) {
                $data['live_photo'] = $request->file('live_photo')->store('live_photos', 'public');
            }

            Purchase::create($data);

            DB::commit();

            return redirect()->route('purchases.index')
                ->with('success', 'Purchase created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();

            // Clean up uploaded files on error
            if (isset($data['id_proof_front'])) Storage::disk('public')->delete($data['id_proof_front']);
            if (isset($data['id_proof_back'])) Storage::disk('public')->delete($data['id_proof_back']);
            if (isset($data['invoice_bill_photo'])) Storage::disk('public')->delete($data['invoice_bill_photo']);
            if (isset($data['live_photo'])) Storage::disk('public')->delete($data['live_photo']);

            return back()->withErrors(['error' => 'Failed to create purchase: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified purchase
     */
    public function show(Purchase $purchase)
    {
        return view('purchases.show', compact('purchase'));
    }

    /**
     * Show the form for editing the specified purchase
     */
    public function edit(Purchase $purchase)
    {
        return view('purchases.edit', compact('purchase'));
    }

    /**
     * Update the specified purchase
     */
    public function update(PurchaseRequest $request, Purchase $purchase)
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();
            $oldFiles = [
                'id_proof_front' => $purchase->id_proof_front,
                'id_proof_back' => $purchase->id_proof_back,
                'invoice_bill_photo' => $purchase->invoice_bill_photo,
                'live_photo' => $purchase->live_photo,
            ];

            // Handle file uploads
            if ($request->hasFile('id_proof_front')) {
                $data['id_proof_front'] = $request->file('id_proof_front')->store('id_proofs', 'public');
            }

            if ($request->hasFile('id_proof_back')) {
                $data['id_proof_back'] = $request->file('id_proof_back')->store('id_proofs', 'public');
            }

            if ($request->hasFile('invoice_bill_photo')) {
                $data['invoice_bill_photo'] = $request->file('invoice_bill_photo')->store('invoice_bills', 'public');
            }

            if ($request->hasFile('live_photo')) {
                $data['live_photo'] = $request->file('live_photo')->store('live_photos', 'public');
            }

            $purchase->update($data);

            // Delete old files
            foreach ($oldFiles as $field => $oldFile) {
                if ($oldFile && isset($data[$field]) && $oldFile !== $data[$field]) {
                    Storage::disk('public')->delete($oldFile);
                }
            }

            DB::commit();

            return redirect()->route('purchases.index')
                ->with('success', 'Purchase updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to update purchase: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified purchase
     */
    public function destroy(Purchase $purchase)
    {
        try {
            DB::beginTransaction();

            // Delete associated files
            if ($purchase->id_proof_front) Storage::disk('public')->delete($purchase->id_proof_front);
            if ($purchase->id_proof_back) Storage::disk('public')->delete($purchase->id_proof_back);
            if ($purchase->invoice_bill_photo) Storage::disk('public')->delete($purchase->invoice_bill_photo);
            if ($purchase->live_photo) Storage::disk('public')->delete($purchase->live_photo);

            $purchase->delete();

            DB::commit();

            return redirect()->route('purchases.index')
                ->with('success', 'Purchase deleted successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to delete purchase: ' . $e->getMessage()]);
        }
    }
}
