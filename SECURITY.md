# Security Policy

## Supported Versions

| Version | Supported          |
| ------- | ------------------ |
| 1.x     | :white_check_mark: |

## Reporting a Vulnerability

**Please do not open a public GitHub issue for security vulnerabilities.**

If you discover a security vulnerability in this project, please report it
responsibly by emailing the maintainer directly:

**Contact:** Abyan Arif — open a **private** security advisory on GitHub at
`https://github.com/abyanarif/aplikasi-kasir/security/advisories/new`

### What to include

- A description of the vulnerability and its potential impact.
- Steps to reproduce the issue (proof-of-concept code or screenshots help).
- The version(s) of the application you tested against.
- Any suggested fix, if you have one.

### Response timeline

- **Acknowledgement**: within 72 hours of your report.
- **Initial assessment**: within 7 days.
- **Fix & release**: as soon as reasonably possible, depending on severity.

You will be credited in the release notes unless you request otherwise.

## Scope

This application is designed for **local/offline network deployment only**. It
is not intended to be exposed directly to the public internet. If you deploy it
on a public server, please ensure it is behind a firewall or VPN, use HTTPS,
rotate the `APP_KEY`, and change the default seeded credentials immediately.

Default seeded credentials (`admin@toko.com` / `admin123`,
`cashier@toko.com` / `cashier123`) are for development/demo only. **Change
them before any production or shared use.**
