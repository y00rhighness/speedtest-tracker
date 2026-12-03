# 🐇 Speedtest Tracker

Speedtest Tracker is a self-hosted application that monitors the performance and uptime of your internet connection.

![Dashboard](.github/screenshots/dashboard.png)

## Features

- **Automated Tests**: Schedule regular speed tests to monitor your internet connection's performance over time.
- **Detailed Metrics**: Capture download and upload speeds, ping and jitter.
- **Historical Data**: View historical data and trends to identify patterns and issues with your internet connection.
- **Notifications**: Receive notifications when your internet performance drops below a certain threshold.
- **Multi-Language Support**: Available in multiple languages with community translations via [Crowdin](https://crowdin.com/project/speedtest-tracker).

## Getting Started

This branch uses LibreSpeed CLI v1.0.15 for manual, scheduled and API tests. Build from this checkout to run it. The published upstream images use upstream application code.

For a source installation, install the pinned `librespeed-cli` release on the queue worker's PATH and follow the usual application setup. The included Sail Dockerfile installs the CLI on amd64 and arm64. With the project's Sail dependencies and environment configured, rebuild with `./vendor/bin/sail build laravel.test` and start with `./vendor/bin/sail up -d`. Run `artisan queue:work` and `artisan schedule:work` in the app environment for queued and scheduled tests.

- **Existing installation** — Let queued tests finish before switching branches, then restart the workers. Historical results keep their original provider. Clear any Ookla IDs from `SPEEDTEST_SERVERS` and `SPEEDTEST_BLOCKED_SERVERS` or replace them with LibreSpeed IDs.
- **Public servers** — Leave `LIBRESPEED_LOCAL_JSON` unset for the public catalog. List available IDs with `php artisan app:librespeed-list-servers` or `GET /api/v1/librespeed/list-servers`. The previous list route and its token permission are supported.
- **Self-hosted server** — Set `LIBRESPEED_LOCAL_JSON` to the absolute path of a [LibreSpeed server-list JSON file](https://github.com/librespeed/speedtest-cli#use-a-custom-backend-server-list). Make the same file readable at that path by the web app and queue worker. Use a server outside your LAN to measure WAN throughput.
- **Results** — Download and upload retain the existing chart and API units. LibreSpeed reports idle ping and jitter. Packet loss, loaded latency, automatic selection's numeric server ID, and public share links are unavailable.

- [Configurations](https://docs.speedtest-tracker.dev/getting-started/environment-variables) are used to tailor Speedtest Tracker to your needs.
- [Notifications](https://docs.speedtest-tracker.dev/settings/notifications) channels alert you when issues happen.
- [Frequently Asked Questions](https://docs.speedtest-tracker.dev/help/faqs) are common questions that can help you resolve issues.

## Translations

Speedtest Tracker supports multiple languages thanks to our community translators!

**Request a new language**: Visit our [Crowdin project](https://crowdin.com/project/speedtest-tracker) and request a new language directly in crowdin.

**Help translate**: Join our [Crowdin project](https://crowdin.com/project/speedtest-tracker) to contribute translations in your language. All translation levels are welcome!
