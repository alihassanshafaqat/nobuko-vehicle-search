# Nobuko Japan — Vehicle Search

A responsive vehicle search mini-application built with PHP, HTML/CSS, and vanilla JavaScript.

---

## Setup Instructions

### Requirements
- PHP 7.4 or higher (PHP 8.x recommended)
- Any local web server that supports PHP

### Option A – PHP Built-in Server (Quickest)
```bash
# Clone or unzip the project, then:
cd nobuko-vehicle-search
php -S localhost:8000
```
Open **http://localhost:8000** in your browser.

### Option B – XAMPP / WAMP / MAMP
1. Copy the `nobuko-vehicle-search/` folder into your server's root:
   - XAMPP → `htdocs/`
   - WAMP  → `www/`
   - MAMP  → `htdocs/`
2. Start Apache from the control panel.
3. Visit **http://localhost/nobuko-vehicle-search/**

### Option C – Laravel Valet / Herd (macOS)
```bash
cd nobuko-vehicle-search
valet link nobuko
```
Visit **http://nobuko.test**

---

## Project Structure

```
nobuko-vehicle-search/
├── index.php          # Entry point: dataset, filtering logic, HTML template
├── assets/
│   ├── style.css      # All styles (custom properties, responsive grid, animations)
│   └── app.js         # Dynamic dropdown, modal, form UX
└── README.md          # This file
```

---

## Implementation Summary

### Backend (PHP — `index.php`)

| Concern | Approach |
|---|---|
| **Mock dataset** | 31 vehicles across 5 makers (Toyota, Honda, Nissan, Mazda, Subaru) with `type`, `price`, `mileage`, and `color` fields |
| **Filtering** | Server-side `POST` handler — iterates the dataset and applies `maker`, `model`, and `year` filters only when a value is provided (partial filtering supported) |
| **Sorting** | Results sorted newest-year-first via `usort` |
| **Model options** | Built dynamically from the dataset into a `$modelsByMaker` map, serialised to JSON and passed to JS |
| **Security** | All output run through `htmlspecialchars()` to prevent XSS |

### Frontend (HTML/CSS/JS)

| Concern | Approach |
|---|---|
| **Dynamic Model dropdown** | `app.js` listens to `change` on the Maker `<select>` and rebuilds Model options from the `modelsByMaker` JSON object injected by PHP — no extra HTTP request needed |
| **Responsive layout** | CSS Grid with `auto-fill` / `minmax` for the vehicle card grid; filter grid collapses from 4-column → 2-column → 1-column at breakpoints 900 px and 600 px |
| **Empty state** | Shown when a search returns zero results; includes an SVG illustration, descriptive copy, and a "Browse All Vehicles" reset link |
| **Default state** | Shown before any search is performed — prompts the user to use the filters |
| **Active filter tags** | Pills rendered below the filter form showing which filters are active, with a global "Clear all" link |

### UX Improvement — Quick-View Modal
Clicking **View Details** on any result card opens a full-detail overlay without a page reload. The modal:
- Animates in with a scale + translate transition
- Shows make, model, year, mileage, color, type, and price
- Closes via the × button, clicking the backdrop, or pressing `Escape`
- Traps scroll and shifts focus to the close button for accessibility

### Design
- **Aesthetic:** Refined editorial / Japanese luxury
- **Fonts:** Syne (display headings) + DM Sans (body)
- **Palette:** Warm paper tones (`#f6f4f0`) with deep ink (`#0e0e0e`) and a signature red accent (`#c0392b`)
- **Motion:** Card stagger-in animation on results, hover lift on cards, button micro-interactions

---

## Git Workflow

This project follows a structured branching strategy as specified:

```
main
├── ui-branch            ← page layout, filter form, results UI, empty state, modal
├── backend-branch       ← mock dataset, PHP filtering, result rendering
├── integration-branch   ← merge of ui-branch + backend-branch (fully functional)
│   └── ← content-update merged in (heading / copy / button label updates)
└── content-update       ← branched from main, updates filter heading & empty-state copy
```

### Branch-by-Branch Breakdown

#### `main`
Initial project scaffold — empty `index.php`, `assets/style.css`, `assets/app.js`, and `README.md`.

#### `ui-branch` (from `main`)
- Full page layout: header, hero, filter panel, results section, footer
- Filter form with Make / Model / Year selects and Search button
- Vehicle card grid markup (static/placeholder)
- Empty state UI with SVG illustration
- Quick-View modal (UX improvement)
- Complete CSS including responsive breakpoints and animations

#### `backend-branch` (from `main`)
- 31-vehicle mock dataset array
- `$modelsByMaker` map built from dataset
- `POST` filter logic with maker / model / year matching
- Result rendering loop with `htmlspecialchars` output
- JSON serialisation of model map for JS consumption

#### `integration-branch` (merge of `ui-branch` + `backend-branch`)
- Both branches merged; `index.php` conflicts resolved by combining the PHP logic block (top) with the HTML template (below)
- Verified: dynamic dropdown works, filtering works, all UI states render correctly

#### `content-update` (from `main`)
- Filter section heading updated: **"Search Inventory"**
- Empty-state message updated: **"No Vehicles Match Your Search"** + revised body copy
- Search button label updated: **"Search Vehicles"**

#### Final merge: `content-update` → `integration-branch`
- Content updates applied on top of the fully functional integration
- No logic conflicts — only text/copy changes

---

## Merge Conflict Handling

The main conflict point was `index.php`, which both `ui-branch` and `backend-branch` modified:

- **`ui-branch`** built out the full HTML template
- **`backend-branch`** added the PHP data and filtering block at the top

**Resolution:** During the `integration-branch` merge, the PHP logic block (dataset, filter vars, filtering loop) was placed at the very top of the file before any HTML output, and the HTML template was updated to use the PHP variables (`$filtered`, `$makers`, `$modelsByMaker`, etc.). No functionality was lost from either branch.

The `content-update` merge into `integration-branch` was clean (fast-forward-compatible) since it only touched string literals in the HTML template that neither previous branch had touched since the merge.

---

## Notes
- No database or external dependencies required — all data is in-memory mock data
- No build step — pure PHP + vanilla JS + CSS
- Tested on PHP 8.1 and 8.2
