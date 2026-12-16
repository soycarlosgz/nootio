# Nootio – Moodboarding App

Nootio is a visual moodboarding application that lets you organize ideas, images, notes, links, and colors into interactive boards. Create and arrange content freely using drag and drop, resize and rotate images, and keep everything organized in one place.

## ✨ Features

### Create and manage boards

Create your own boards and access them from your dashboard. Organize your creative projects and keep your ideas in one place.

![Create a new board](docs/screenshots/CreateBoard.jpg)

![Dashboard](docs/screenshots/Dashboard.jpg)

### Search and organize

Search and filter your boards and content to quickly find what you're looking for.

![Search and sort](docs/screenshots/SearchAndSort.gif)

### Interactive cards

Create and arrange cards using drag and drop. Freely move elements around your board to build your visual compositions.

![Drag and drop cards](docs/screenshots/DragAndDrop.gif)

### Image cards

Add images to your boards, resize and rotate them freely. Open images in full-screen view and zoom in to explore details.

![Resize and rotate images](docs/screenshots/ImagesResizeAndRotate.png)

### Notes, checklists and links

Add text notes, create checklists to keep track of tasks, and attach URLs to your boards.

![Notes, checklists and URLs](docs/screenshots/NotesChecklistsAndUrls.jpg)

### Color cards and snapping

Create color cards to build palettes and organize color references. Hold `Ctrl` while dragging cards to enable snapping.

![Color cards and drag snapping](docs/screenshots/ColorCardsAndDragSnap.jpg)

### Delete cards

Remove cards by selecting them and pressing `Delete` on your keyboard, or simply drag them into the trash bin.

![Color cards and drag snapping](docs/screenshots/DragAndDelete.gif)

---

## 🛠️ System Information

- **Backend:** CodeIgniter 4
- **Frontend:** Vue 3
- **Bundler:** Vite

## 🚀 Installation & Setup

### Environment Variables

- Configure CodeIgniter's `.env` file in the project root.
- Configure the NPM `.env` file inside the `frontend` folder.

### Installing Dependencies

* **CI:** Create the required cache folders:
  ```bash
  mkdir -p /writable/{cache,logs,session,uploads}
  ```

* **Dependencies:** Install PHP and frontend dependencies:
  ```bash
  composer install
  npm install
  ```

* **Asset compilation:** Start the Vite development watcher:
  ```bash
  npm run watch
  ```

* **SVG compression:** Optimize SVG assets:
  ```bash
  npm run svgclean
  ```

### Database Setup

Create the database (.sql included).

---

## ⚡ Spark Commands

All commands must be executed from the project root.

* **Create a new Card type:**
  ```bash
  php spark make:card media
  ```

---

## 📚 Documentation

### Creating a New Card Type

Nootio uses a modular Card system. Follow these steps to extend it with new Card types.

#### 1. Automated File Creation

Run the following command from the project root:

```bash
php spark make:card CARDNAME
```

This automatically generates:
- The Card model.
- A new `card.vue` component.
- A new `.scss` stylesheet.

#### 2. Controller

Register the new Card type in the controller library:

`app/Libraries/CardLibrary`

#### 3. Database Table

Create a new database table using the following naming convention:

`card_{CARDNAME}`

#### 4. Vue Component

Import the new Card component in `card.vue`:

```javascript
import CARDNAME from './{vueName}.vue';
```

Then update the `componentMap` array to register the new component.

#### 5. SCSS

Import the new stylesheet in `board/_card.scss`:

```scss
@use '{scssName}';
```
