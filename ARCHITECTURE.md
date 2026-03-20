# Architecture: dashtrends

## Purpose

A PrestaShop native module providing the "Trends" dashboard widget — a chart visualising sales, orders, and visitor trends over time in the Back Office dashboard.

## Directory Structure

```
dashtrends.php                   — Module entry point: hook registration, trend data, widget rendering
views/
  templates/hook/                — Smarty template for the dashboard chart widget
  js/                            — Frontend JavaScript for chart rendering (chart library integration)
translations/                    — Module translation strings
upgrade/
  upgrade-2.1.0.php              — Migration for version 2.1.0
tests/phpstan/                   — PHPStan static analysis configuration
```

## Key Design Decisions

- **Chart-based visualisation** — uses a frontend JS chart library to render trend lines; data is JSON-encoded and passed to the template.
- **PrestaShop stats API** — queries built-in statistics tables for sales/visit data; no custom storage.
- **Time-range filtering** — the date range is controlled by the Back Office dashboard date picker.

## Extension Points

- Override the Smarty template to replace the chart library or add new data series.
