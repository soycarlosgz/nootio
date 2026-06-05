# Nootio project starter

## Syste info

- Framework: Code Igniter 4
- FrontEnd: Vue3
- Bundler: Vite

## Installation & Setup

### Environment Variables
Set up Codeigniter's `.env` on root.
Set up NPM `.env` on frontend folder.

### Installing dependencies
All run on root

* **Dependencies:** Run `composer install`
* **Assets compilation:** Run `npm run watch`
* **SVG compression:** Run `npm run svgclean`

Run `artisan` for database creation.

### Spark commands:
All run on root

* New Card: Run: `php spark make:card media`

## Documentation

#### To create a new card:
* **Automated file creation** Run on root: Run: `php spark make:card CARDNAME`, this will autocreate the model file, new card.vue, and new card .scss.
* **Controller** Add it to the controller library: `app/Libraries/CardLibrary`
* **Table** Create new table on DB with format `card_{CARDNAME}`
* **Vue** Add `import CARDNAME from './{vueName}.vue';` on `card.vue`, and update its componentMap array.
* **Scss**: Add `@use '{scssName}'` on `board/_card.scss.`


# Changelog

## NOOTIO v1.0

- **Started**: May 2025
- **Completed**: June 2026

## Status: Gold Master Archive

### Final feature set
- Dashboard
    - Nootebook Search
- Profile
    - Google Login
    - Custom Title
    - Custom Icon
- The board
    - Boards
    - Notes
    - Checklists
    - Color
    - Links
    - Images
    - Headings
- Board Mechanics
    - Drag
    - Rezise
    - Rotate
- Iconography
    - 77 icon set
    - Cleanup script

### Planned DLC
- Stickers
- Dropdown redesign
- Link formats extensions
