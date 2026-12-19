<h1 align="center">Smart Inventory</h1>

<p align="center">
  <strong>Manage smarter. Grow faster.</strong><br>
  Inventory, warehouses, purchasing, sales and fulfilment in one platform.
</p>

<p align="center">
  Maintained by <strong>PT Software House</strong> · Based on <a href="https://github.com/Inventoros/Inventoros">Inventoros</a>
</p>

<p align="center">
  <a href="#features">Features</a> ·
  <a href="#getting-started">Get Started</a> ·
  <a href="#documentation">Documentation</a> ·
  <a href="#license">License</a>
</p>

<p align="center">
  <img alt="Laravel 13" src="https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white">
  <img alt="PHP 8.4" src="https://img.shields.io/badge/PHP-8.4-777BB4?style=flat-square&logo=php&logoColor=white">
  <img alt="Vue 3" src="https://img.shields.io/badge/Vue-3-4FC08D?style=flat-square&logo=vuedotjs&logoColor=white">
  <img alt="Inertia v3" src="https://img.shields.io/badge/Inertia-v3-9553E9?style=flat-square">
  <img alt="License: AGPL v3" src="https://img.shields.io/badge/License-AGPL--3.0-2563EB?style=flat-square">
</p>

## Overview

Smart Inventory is an open-source inventory and warehouse management platform maintained by PT Software House for small and medium-sized businesses, retailers, wholesalers and growing distribution teams.

Built on the Inventoros project, Smart Inventory brings product management, stock control, purchasing, sales and warehouse operations together. It is being adapted for businesses in Myanmar, with a focus on practical workflows and local business requirements.

The project aims to support both self-hosted installations and a managed, subscription-based service. Managed hosting and billing are part of the product direction, not a claim that subscription functionality is already available in this repository.

## Features

The following modules are inherited from the upstream inventory platform. Availability may depend on the version, configuration and integrations enabled in this fork.

### Inventory and Products

- Product catalogue, categories, SKUs, barcodes and pricing
- Product variants, kits, bundles and assemblies
- Batch, lot, expiry and serial number tracking
- Barcode and QR label generation and scanning
- Stock levels, adjustments, reorder points and low-stock alerts
- CSV import and export, cycle counts and stock audits

### Warehouse Management

- Multiple warehouses and storage locations
- Aisle, shelf and bin-level organization
- Warehouse-specific staff access and switching
- Internal and inter-warehouse stock transfers
- Default warehouses, capacity and reorder levels

### Purchasing and Supplier Management

- Supplier profiles and product-supplier relationships
- Purchase orders and goods receiving
- Receiving into specific warehouse locations
- Supplier price history and ratings
- Replenishment based on reorder points
- Approval workflows for purchasing and stock operations

### Sales and Order Management

- Customer records and sales order lifecycle
- Automatic stock updates during order processing
- Discounts, payments, refunds and receivables aging
- PDF invoices, returns and exchanges
- Customer portal for orders, shipments, invoices and return requests

### Shipping and Fulfilment

- Picking lists and packing slips
- Partial and manual shipments
- EasyPost shipping integration when configured
- Tracking webhooks, polling and shipment notifications

### Reports and Analytics

- Inventory valuation and stock movement
- Sales, margins and stock turnover
- Low stock, dead stock and ABC analysis
- Custom report builder, scheduled reports
- CSV, Excel and PDF export

### Organizations, Users and Permissions

- Multi-organization support
- Role-based permissions and custom roles
- Warehouse-level access control
- Two-factor authentication
- API token management and activity logs

### Integrations and Platform

- REST API v1, GraphQL and MCP server
- Webhooks, email notifications and templates
- Plugin architecture with hooks and extensions
- Installation wizard and update manager
- Backup support, dark mode and command palette

## Technology Stack

| Layer | Technology |
| --- | --- |
| Backend | PHP 8.4, Laravel 13 |
| Frontend | Vue 3, Inertia.js v3 |
| Styling | Tailwind CSS |
| Database | PostgreSQL or MySQL |
| Frontend tooling | Node.js 22, npm, Vite |
| APIs | REST, GraphQL, MCP |
| Authentication | Laravel authentication and Sanctum API tokens |
| License | AGPL-3.0-only |

Version requirements reflect the supplied upstream README. Always check the fork's `composer.json`, `composer.lock`, `package.json` and related configuration before installing.

## Getting Started

### Requirements

- PHP 8.4 with the required extensions
- Composer
- Node.js 22 and npm
- MySQL or PostgreSQL
- Git

### Local Development

Clone your Smart Inventory fork and open the project directory. Replace `YOUR_USERNAME` with the GitHub account or organization that owns the fork.

```bash
git clone https://github.com/YOUR_USERNAME/smart-inventory.git
cd smart-inventory

composer install
npm ci
npm run build
```

If an environment file does not already exist, create it from the example:

```bash
if [ ! -f .env ]; then
    cp .env.example .env
    php artisan key:generate
fi
```

If `.env` already exists, verify that `APP_KEY` has been configured. Do not regenerate the key on an existing installation. Configure the database and other settings as required by the fork.

Start the local application:

```bash
php artisan serve
```

Open `http://127.0.0.1:8000/install` on a fresh installation and follow the setup wizard. For frontend development, run the Vite server in another terminal:

```bash
npm run dev
```

### Optional Demo Data

If your fork includes the custom PT Myanmar seeder, and the application database has been set up, you can populate a local demo environment with the sample organization, suppliers, products, warehouses, locations and draft purchase orders:

```bash
php artisan db:seed --class=DemoDataSeeder
```

Use this only in a development or fixture environment; do not load sample data into a live customer database.

### Production Deployment

For deployment, configure the web server to serve Laravel's `public/` directory, set production environment variables, build the frontend assets and configure HTTPS, queues, scheduled tasks and backups as required by the application.

Review the upstream [installation guides](https://inventoros.com/docs/getting-started) for reference. The upstream one-line installer and Packagist package install Inventoros, not this customized fork.

## Development and Upstream

Smart Inventory is a fork of [Inventoros](https://github.com/Inventoros/Inventoros). Keep the upstream repository configured so improvements and security fixes can be reviewed and merged into Smart Inventory.

```bash
git remote add upstream https://github.com/Inventoros/Inventoros.git
git fetch upstream
```

Only add the upstream remote if it does not already exist. Review upstream changes and test them on a development branch before deploying them to production.

## Documentation

The following documentation is inherited from the upstream project. Some instructions, screenshots and names may still refer to Inventoros.

| Topic | Reference |
| --- | --- |
| Features | [Feature overview](docs/feature-overview.md) |
| Development and configuration | [Development guide](docs/development.md) |
| Installation | [Upstream installation guides](https://inventoros.com/docs/getting-started) |
| Screenshots | [Upstream screenshots](docs/screenshots.md) |
| API | [API guide](docs/api/README.md) / [Endpoint list](docs/api-endpoints.md) |
| MCP | [MCP server](docs/mcp/README.md) |
| Plugins | [Plugin development](docs/PLUGIN_DEVELOPMENT.md) |
| Deployment | [cPanel guide](CPANEL.md) / [External file storage](docs/external-storage.md) |
| Security | [Security policy](SECURITY.md) |
| Contributing | [Contribution guide](CONTRIBUTING.md) |
| Change history | [Upstream changelog](CHANGELOG.md) |

## License

Smart Inventory is a modified distribution of Inventoros, released under the [GNU Affero General Public License v3.0](LICENSE) (AGPL-3.0-only).

Original project copyright (c) 2025-2026 Inventoros ([inventoros.com](https://inventoros.com)).

Smart Inventory modifications and branding are maintained by PT Software House. The original copyright and license notices are retained.

If you operate a modified version of the software as a network service, the AGPL requires that the users interacting with that modified version remotely be offered access to its corresponding source code under the terms of the license. For managed installations, the corresponding source must match the version actually deployed.

Inventoros releases up to and including v1.0.8 were published under the MIT license and remain available under those terms.

## Acknowledgements

Smart Inventory is built on the work of the Inventoros maintainers and open-source contributors. PT Software House gratefully acknowledges their contributions to the original platform.

- Original project: [Inventoros](https://github.com/Inventoros/Inventoros)
- Original website: [inventoros.com](https://inventoros.com)
- Original documentation: [Inventoros Docs](https://inventoros.com/docs)

---

<p align="center">
  <strong>Smart Inventory</strong><br>
  A project by PT Software House.
</p>
