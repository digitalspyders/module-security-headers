# Magento 2 Security Headers Module

This module adds important security headers to your Magento 2 store to enhance security and privacy.

## Features

- Adds Referrer-Policy header with strict-origin-when-cross-origin value
- Adds Permissions-Policy header to restrict geolocation, microphone, and camera access

## Installation

### Composer Installation

```bash
composer require digitalspyders/module-security-headers
bin/magento module:enable DigitalSpyders_SecurityHeaders
bin/magento setup:upgrade
```

### Manual Installation

1. Create the following directory in your Magento installation: `app/code/DigitalSpyders/SecurityHeaders`
2. Download the module files and place them in the directory
3. Run the following commands:
```bash
bin/magento module:enable DigitalSpyders_SecurityHeaders
bin/magento setup:upgrade
```

## Configuration

No additional configuration is needed. The module automatically adds the security headers to all responses.

## Support

For issues or feature requests, please contact Digital Spyders at admin@digitalspyders.net.

## License

This module is licensed under the MIT License.
