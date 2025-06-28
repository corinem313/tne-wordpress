# CRNM User Profile Plugin - Email Configuration

This plugin is optimized to work with the **WP Mail SMTP** plugin for reliable email delivery.

## How It Works

### 1. **Email Flow**
1. When a new client profile is created, a WordPress user is created with a temporary password
2. A password reset email is automatically sent to the client
3. The email contains a secure link to set their password
4. Client clicks the link and sets their own password

### 2. **WP Mail SMTP Integration**
- The plugin automatically detects if WP Mail SMTP is active
- Uses WordPress's native `wp_mail()` function, which WP Mail SMTP intercepts
- Provides proper HTML formatting and headers
- Logs all email attempts for debugging

### 3. **Email Features**
- ✅ **HTML Email Templates** - Beautiful, responsive email design
- ✅ **Proper Headers** - Includes reply-to and content-type headers
- ✅ **Error Logging** - All email attempts are logged
- ✅ **Test Function** - Built-in email testing capability
- ✅ **Admin Notices** - Shows email configuration status

## Testing Email Delivery

### Test URL
Visit this URL to test if emails are working:
```
https://yoursite.com/?test_email=1
```

### What the Test Does
- Sends a test email to your admin email address
- Shows your current email configuration
- Displays WP Mail SMTP settings if active
- Logs the attempt for debugging

## WP Mail SMTP Configuration

### Recommended Settings
1. **Mailer:** Gmail, SendGrid, Mailgun, or your preferred SMTP service
2. **From Email:** `noreply@yourdomain.com` or your admin email
3. **From Name:** Your site name (e.g., "Team No Excuses")
4. **Force From Email:** ✅ Enable
5. **Force From Name:** ✅ Enable

### Testing Connection
1. Go to **WP Mail SMTP > Settings**
2. Click **"Test Email"** button
3. Send a test email to verify your configuration

## Email Templates

The plugin sends beautifully formatted HTML emails with:
- Professional styling
- Clear call-to-action buttons
- Security warnings about link expiration
- Contact information for support

## Troubleshooting

### Common Issues
1. **Emails not being sent**
   - Check WP Mail SMTP configuration
   - Verify SMTP credentials
   - Test with the built-in test function

2. **Emails going to spam**
   - Ensure proper SPF/DKIM setup
   - Use a verified domain email address
   - Check email content for spam triggers

3. **Test emails not working**
   - Check WordPress error logs
   - Verify admin email is set correctly
   - Ensure you're logged in as an administrator

### Error Logs
Check these locations for error logs:
- WordPress debug log: `wp-content/debug.log`
- WP Mail SMTP logs: **WP Mail SMTP > Tools > Email Log**

## Benefits of WP Mail SMTP

- **Better Delivery Rates** - Professional SMTP servers
- **Email Tracking** - See delivery status and opens
- **Multiple Mailers** - Gmail, SendGrid, Mailgun, etc.
- **Advanced Features** - Email logs, debugging tools
- **Professional Setup** - Proper authentication and headers

## Support

For issues with:
- **WP Mail SMTP**: Check the plugin documentation
- **Email delivery**: Use the test function and check logs
- **Plugin functionality**: Check WordPress error logs 