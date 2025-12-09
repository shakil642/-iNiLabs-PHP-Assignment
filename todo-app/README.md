# Task 5: Todo Application Architecture

## Overview
This application follows the **Monolithic Structure with Vue.js Integration**, which is the standard, modern way to build apps using the Laravel ecosystem (Laravel 11 + Vite).

## Why two terminals?
In a decoupled stack (like MERN), the Frontend and Backend are two completely separate apps.
In this **Laravel Hybrid** setup:

1.  **Backend (Port 8000)**: Laravel serves the base HTML page (`welcome.blade.php`). This is the "Entry Point".
2.  **Frontend (Port 5173)**: Vite acts purely as an **Asset Server**. It injects the Vue.js code and Tailwind CSS styles into the Laravel page.

### The Flow
- **User** visits `http://127.0.0.1:8000` (Laravel).
- **Laravel** says: "I need styles!" and loads them from `http://localhost:5173` (Vite).
- **Vite** serves the updated styles instantly (Hot Module Replacement).

## Why is this "Professional"?
This architecture allows for:
- **Unified Deployment**: You deploy ONE project, not two.
- **Shared State**: Easier to pass server-side data (like User IDs) to Vue.
- **No CORS Issues**: Since they live on the same domain in production.

## How to Run locally
1.  **Start Backend**: `sh run_backend.sh`
2.  **Start Frontend Asset Server**: `npm run dev`
3.  **Visit**: [http://127.0.0.1:8000](http://127.0.0.1:8000)
