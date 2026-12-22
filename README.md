# cgfdriveways.com

Website for CGF Driveway Refurbishments, a driveway, patio and decking business in Gloucestershire. Designed and developed by Elliot Giles (Hardbyte Marketing) in 2024.

- Plain PHP, CSS and JavaScript, with no framework or build step
- Pages: home, driveways, patios, decking, block paving and tarmac, each with a rotating image header
- Contact form protected by Cloudflare Turnstile, sent by SMTP with PHPMailer (`mail.php`)
- `admin/` is a small order-email form carried over from another project

## Run it locally

```sh
composer install
php -S localhost:8000
```

The pages work without any settings. To send mail, set the variables listed in `.env.example` in the web server's environment; the site does not read a `.env` file by itself. On Apache, `admin/.htaccess` needs its own password file.

The phone numbers in this copy are placeholders.
