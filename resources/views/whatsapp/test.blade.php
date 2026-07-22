@extends('layouts.app')

@section('title', 'WhatsApp Integration Test')
@section('page-title', 'WhatsApp Integration Test')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-whatsapp me-2"></i>
                        WhatsApp Integration Testing
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Status Check -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0">
                                        <i class="bi bi-info-circle me-2"></i>
                                        Service Status
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div id="status-content">
                                        <p class="mb-2">Checking WhatsApp service status...</p>
                                        <button class="btn btn-primary btn-sm" onclick="checkStatus()">
                                            <i class="bi bi-arrow-clockwise me-2"></i>Check Status
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card border-info">
                                <div class="card-header bg-info text-white">
                                    <h6 class="mb-0">
                                        <i class="bi bi-gear me-2"></i>
                                        Configuration
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-2">
                                        <strong>Access Token:</strong>
                                        <span class="badge bg-{{ config('services.whatsapp.access_token') ? 'success' : 'danger' }}">
                                            {{ config('services.whatsapp.access_token') ? 'Configured' : 'Not Set' }}
                                        </span>
                                    </div>
                                    <div class="mb-2">
                                        <strong>Phone Number ID:</strong>
                                        <span class="badge bg-{{ config('services.whatsapp.phone_number_id') ? 'success' : 'danger' }}">
                                            {{ config('services.whatsapp.phone_number_id') ? 'Configured' : 'Not Set' }}
                                        </span>
                                    </div>
                                    <div class="mb-2">
                                        <strong>Version:</strong>
                                        <span class="badge bg-secondary">{{ config('services.whatsapp.version', 'v18.0') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Test Message Form -->
                    <div class="card border-success">
                        <div class="card-header bg-success text-white">
                            <h6 class="mb-0">
                                <i class="bi bi-send me-2"></i>
                                Send Test Message
                            </h6>
                        </div>
                        <div class="card-body">
                            <!-- WhatsApp Web Info -->
                            <div class="alert alert-info border-0 shadow-sm rounded-3">
                                <h6><i class="bi bi-whatsapp me-2"></i>Direct WhatsApp Web Integration</h6>
                                <p class="mb-2">This application uses direct WhatsApp Web links. No WhatsApp token setup, phone registrations, or developer approvals are required!</p>
                                <p class="mb-0">Enter any phone number and message, then click <strong>Send Test Message</strong> to launch WhatsApp Web with the pre-filled message.</p>
                            </div>

                            <form id="test-message-form">
                                @csrf
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="phone_number" class="form-label">Phone Number <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text">+91</span>
                                                <input type="text" class="form-control" id="phone_number" name="phone_number"
                                                    value="8000018890" placeholder="8000018890" required maxlength="10">
                                            </div>
                                            <div class="form-text">Enter 10-digit mobile number without country code</div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="message" class="form-label">Message</label>
                                            <textarea class="form-control" id="message" name="message" rows="3"
                                                placeholder="Enter your test message here...">This is a test message from Mobile Sell Purchase System. If you receive this, WhatsApp integration is working correctly!</textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <button type="submit" class="btn btn-success" id="send-btn">
                                        <i class="bi bi-whatsapp me-2"></i>Send Test Message
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary" onclick="resetForm()">
                                        <i class="bi bi-arrow-clockwise me-2"></i>Reset Form
                                    </button>
                                </div>

                                 <!-- Quick Test Buttons -->
                                 <div class="mt-3">
                                     <h6>Quick Test with Numbers:</h6>
                                     <div class="btn-group" role="group">
                                         <button type="button" class="btn btn-outline-primary btn-sm" onclick="quickTest('8000018890')">
                                             8000018890 (Honey Mobile)
                                         </button>
                                         <button type="button" class="btn btn-outline-primary btn-sm" onclick="quickTest('9725516774')">
                                             9725516774
                                         </button>
                                     </div>
                                 </div>
                            </form>

                            <!-- Result Display -->
                            <div id="result" class="mt-3" style="display: none;">
                                <div class="alert" id="result-alert">
                                    <span id="result-message"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Phone Number Testing -->
                    <div class="card border-info mt-4">
                        <div class="card-header bg-info text-white">
                            <h6 class="mb-0">
                                <i class="bi bi-telephone me-2"></i>
                                Phone Number Testing
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="test_phone" class="form-label">Test Phone Number</label>
                                        <div class="input-group">
                                            <span class="input-group-text">+91</span>
                                            <input type="text" class="form-control" id="test_phone"
                                                placeholder="9876543210" maxlength="10">
                                        </div>
                                        <div class="form-text">Enter a phone number to test formatting</div>
                                    </div>
                                    <button type="button" class="btn btn-info" onclick="testPhoneFormat()">
                                        <i class="bi bi-check-circle me-2"></i>Test Format
                                    </button>
                                </div>

                                <div class="col-md-6">
                                    <div id="phone-test-result" class="mt-3" style="display: none;">
                                        <h6>Format Result:</h6>
                                        <div class="table-responsive">
                                            <table class="table table-sm">
                                                <tbody>
                                                    <tr>
                                                        <td><strong>Original:</strong></td>
                                                        <td id="original-phone"></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Formatted:</strong></td>
                                                        <td id="formatted-phone"></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Valid:</strong></td>
                                                        <td id="phone-valid"></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Length:</strong></td>
                                                        <td id="phone-length"></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Country Code:</strong></td>
                                                        <td id="country-code"></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Webhook Information -->
                    <div class="card border-warning mt-4">
                        <div class="card-header bg-warning text-dark">
                            <h6 class="mb-0">
                                <i class="bi bi-webhook me-2"></i>
                                Webhook Configuration
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>Webhook URL:</h6>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" id="webhook-url"
                                            value="{{ url('/whatsapp/webhook') }}" readonly>
                                        <button class="btn btn-outline-secondary" type="button" onclick="copyWebhookUrl()">
                                            <i class="bi bi-clipboard"></i>
                                        </button>
                                    </div>
                                    <p class="text-muted small">Use this URL in your Meta Developer Console</p>
                                </div>

                                <div class="col-md-6">
                                    <h6>Verify Token:</h6>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" id="verify-token"
                                            value="{{ config('services.whatsapp.webhook_verify_token', 'your_webhook_verify_token') }}" readonly>
                                        <button class="btn btn-outline-secondary" type="button" onclick="copyVerifyToken()">
                                            <i class="bi bi-clipboard"></i>
                                        </button>
                                    </div>
                                    <p class="text-muted small">Set this token in your Meta Developer Console</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Allowed List Information -->
                    <div class="card border-danger mt-4">
                        <div class="card-header bg-danger text-white">
                            <h6 class="mb-0">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                Fix "Phone Number Not in Allowed List" Error
                            </h6>
                        </div>
                        <div class="card-body">
                            <h6>How to Add Your Phone Number to Allowed List:</h6>
                            <ol>
                                <li><strong>Go to</strong> <a href="https://developers.facebook.com/" target="_blank">Meta Developer Console</a></li>
                                <li><strong>Navigate to</strong> your WhatsApp Business app</li>
                                <li><strong>Click on</strong> "WhatsApp" → "Getting Started"</li>
                                <li><strong>Find</strong> "Add phone numbers to recipient list"</li>
                                <li><strong>Add</strong> your phone number (e.g., 919725516774)</li>
                                <li><strong>Wait</strong> for approval (usually instant)</li>
                            </ol>

                            <div class="alert alert-warning mt-3">
                                <strong>Important:</strong> You can only send messages to phone numbers that are in your allowed list. This is a WhatsApp Business API requirement for security.
                            </div>

                            <h6>Current Error Details:</h6>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <tbody>
                                        <tr>
                                            <td><strong>Error Code:</strong></td>
                                            <td>131030</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Error Type:</strong></td>
                                            <td>Recipient phone number not in allowed list</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Phone Number:</strong></td>
                                            <td>919725516774</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Solution:</strong></td>
                                            <td>Add to allowed list in Meta Console</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Check status on page load
        checkStatus();

        // Handle form submission
        document.getElementById('test-message-form').addEventListener('submit', function(e) {
            e.preventDefault();
            sendTestMessage();
        });
    });

    function checkStatus() {
        const statusContent = document.getElementById('status-content');
        statusContent.innerHTML = '<p class="mb-2">Checking status...</p>';

        fetch('/whatsapp/status')
            .then(response => response.json())
            .then(data => {
                const statusClass = data.configured ? 'success' : 'danger';
                const statusText = data.configured ? 'Ready' : 'Not Configured';

                statusContent.innerHTML = `
                <div class="mb-2">
                    <strong>Status:</strong>
                    <span class="badge bg-${statusClass}">${statusText}</span>
                </div>
                <div class="mb-2">
                    <strong>Timestamp:</strong>
                    <small class="text-muted">${new Date(data.timestamp).toLocaleString()}</small>
                </div>
                <button class="btn btn-primary btn-sm" onclick="checkStatus()">
                    <i class="bi bi-arrow-clockwise me-2"></i>Refresh
                </button>
            `;
            })
            .catch(error => {
                statusContent.innerHTML = `
                <div class="mb-2">
                    <strong>Status:</strong>
                    <span class="badge bg-danger">Error</span>
                </div>
                <div class="mb-2">
                    <small class="text-danger">Failed to check status</small>
                </div>
                <button class="btn btn-primary btn-sm" onclick="checkStatus()">
                    <i class="bi bi-arrow-clockwise me-2"></i>Retry
                </button>
            `;
            });
    }

    function sendTestMessage() {
        const phoneInput = document.getElementById('phone_number');
        const messageInput = document.getElementById('message');
        
        let phoneNumber = phoneInput.value.trim().replace(/\D/g, '');
        if (phoneNumber.length === 10) {
            phoneNumber = '91' + phoneNumber;
        }
        
        if (!phoneNumber) {
            alert('Please enter a valid phone number');
            return;
        }
        
        const message = messageInput.value;
        const waUrl = `https://api.whatsapp.com/send?phone=${phoneNumber}&text=${encodeURIComponent(message)}`;
        
        window.open(waUrl, '_blank');
        
        // Show success alert locally
        const result = document.getElementById('result');
        const resultAlert = document.getElementById('result-alert');
        const resultMessage = document.getElementById('result-message');
        
        resultAlert.className = 'alert alert-success border-0 shadow-sm';
        resultMessage.innerHTML = `<i class="bi bi-check-circle-fill me-2"></i>Redirecting to WhatsApp Web... if it didn't open automatically, <a href="${waUrl}" target="_blank" class="alert-link text-decoration-underline fw-bold">click here to open chat</a>.`;
        result.style.display = 'block';
    }

    function resetForm() {
        document.getElementById('test-message-form').reset();
        document.getElementById('result').style.display = 'none';
    }

    function copyWebhookUrl() {
        const webhookUrl = document.getElementById('webhook-url');
        webhookUrl.select();
        document.execCommand('copy');
        showCopySuccess('Webhook URL copied!');
    }

    function copyVerifyToken() {
        const verifyToken = document.getElementById('verify-token');
        verifyToken.select();
        document.execCommand('copy');
        showCopySuccess('Verify token copied!');
    }

    function showCopySuccess(message) {
        const toast = document.createElement('div');
        toast.className = 'position-fixed bottom-0 end-0 p-3';
        toast.style.zIndex = '11';
        toast.innerHTML = `
        <div class="toast show" role="alert">
            <div class="toast-header">
                <strong class="me-auto">Success</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body">
                ${message}
            </div>
        </div>
    `;

        document.body.appendChild(toast);

        setTimeout(() => {
            document.body.removeChild(toast);
        }, 3000);
    }

    function testPhoneFormat() {
        const phoneInput = document.getElementById('test_phone');
        const phoneNumber = phoneInput.value.trim();

        if (!phoneNumber) {
            alert('Please enter a phone number to test');
            return;
        }

        // Simple client-side formatting test
        let formatted = phoneNumber.replace(/\D/g, '');

        if (formatted.length === 10) {
            formatted = '91' + formatted;
        } else if (formatted.length === 11 && formatted.startsWith('0')) {
            formatted = '91' + formatted.substring(1);
        }

        // Display results
        document.getElementById('original-phone').textContent = phoneNumber;
        document.getElementById('formatted-phone').textContent = formatted;
        document.getElementById('phone-valid').textContent = formatted.length >= 10 ? 'Yes' : 'No';
        document.getElementById('phone-length').textContent = formatted.length;
        document.getElementById('country-code').textContent = formatted.substring(0, 2);

        document.getElementById('phone-test-result').style.display = 'block';
    }

    function quickTest(phoneNumber) {
        // Set the phone number in the form
        document.getElementById('phone_number').value = phoneNumber;

        // Set a test message
        document.getElementById('message').value = 'This is a quick test message using WhatsApp test number: ' + phoneNumber;

        // Show success message
        const result = document.getElementById('result');
        const resultAlert = document.getElementById('result-alert');
        const resultMessage = document.getElementById('result-message');

        resultAlert.className = 'alert alert-info';
        resultMessage.textContent = `Quick test setup complete! Phone number ${phoneNumber} is ready. Click "Send Test Message" to proceed.`;
        result.style.display = 'block';
    }
</script>
@endsection