# WhatsApp Business API Integration Setup

This document explains how to set up WhatsApp Business API integration for the Mobile Sell Purchase System.

## Prerequisites

1. **Meta Developer Account**: You need a Meta Developer account
2. **WhatsApp Business Account**: Set up a WhatsApp Business account
3. **Phone Number**: A verified phone number for your business
4. **App Review**: Your app needs to be reviewed by Meta (for production use)

## Step-by-Step Setup

### 1. Create Meta Developer Account

1. Go to [Meta for Developers](https://developers.facebook.com/)
2. Create a new app or use an existing one
3. Add WhatsApp product to your app

### 2. Configure WhatsApp Business API

1. In your app dashboard, go to WhatsApp > Getting Started
2. Follow the setup wizard to:
    - Add your phone number
    - Verify your business
    - Set up webhooks (optional)

### 3. Get Required Credentials

You'll need these values from your Meta app:

-   **Access Token**: Long-lived access token from your app
-   **Phone Number ID**: ID of your verified phone number
-   **Business Account ID**: Your WhatsApp Business account ID
-   **Webhook Verify Token**: Custom token for webhook verification

### 4. Environment Configuration

Add these variables to your `.env` file:

```env
# WhatsApp Business API Configuration
WHATSAPP_API_URL=https://graph.facebook.com/v18.0
WHATSAPP_ACCESS_TOKEN=your_whatsapp_access_token_here
WHATSAPP_PHONE_NUMBER_ID=your_phone_number_id_here
WHATSAPP_BUSINESS_ACCOUNT_ID=your_business_account_id_here
WHATSAPP_WEBHOOK_VERIFY_TOKEN=your_webhook_verify_token_here
```

### 5. Test the Integration

1. Create a test sale in the system
2. The system will automatically attempt to send the bill via WhatsApp
3. Check the logs for success/failure messages

## Features

### Automatic Bill Sending

-   When a sale is created, the system automatically generates a PDF bill
-   If WhatsApp is configured, it sends the bill to the customer's phone number
-   If WhatsApp is not configured, the bill is saved locally

### Manual Bill Sending

-   Use the WhatsApp button (📱) in the sales list to manually send bills
-   Useful for resending bills or sending to different numbers

### Message Types Supported

-   **Text Messages**: Simple text notifications
-   **Documents**: PDF bills with captions
-   **Template Messages**: Pre-approved business messages

## Troubleshooting

### Common Issues

1. **"WhatsApp not configured" error**

    - Check your `.env` file has all required WhatsApp variables
    - Verify the access token is valid and not expired

2. **"Failed to send bill" error**

    - Check the customer's phone number format
    - Verify your WhatsApp Business account is active
    - Check Meta app review status

3. **"Permission denied" error**
    - Ensure your app has the required permissions
    - Check if your app is in development mode

### Debug Mode

Enable debug logging by setting `LOG_LEVEL=debug` in your `.env` file. This will show detailed WhatsApp API responses in the logs.

### Testing

For development/testing, you can:

1. Use test phone numbers provided by Meta
2. Send messages to your own verified number
3. Use the WhatsApp Business app to verify message delivery

## Security Considerations

1. **Access Token**: Keep your access token secure and never commit it to version control
2. **Phone Numbers**: Validate customer phone numbers before sending messages
3. **Rate Limits**: Respect WhatsApp API rate limits to avoid account suspension
4. **Webhooks**: If using webhooks, verify the signature to prevent spoofing

## Production Deployment

Before going live:

1. **App Review**: Submit your app for Meta review
2. **Phone Number Verification**: Ensure your business phone number is verified
3. **Business Profile**: Complete your WhatsApp Business profile
4. **Terms of Service**: Ensure compliance with WhatsApp Business policies
5. **Monitoring**: Set up monitoring for message delivery and API errors

## Support

For WhatsApp API issues:

-   Check [Meta Developer Documentation](https://developers.facebook.com/docs/whatsapp)
-   Review [WhatsApp Business Policy](https://www.whatsapp.com/legal/business-policy)
-   Contact Meta Developer Support

For system integration issues:

-   Check the application logs
-   Verify configuration settings
-   Test with a simple text message first
