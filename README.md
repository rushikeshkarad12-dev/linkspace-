# 🔗 LinkSpace - Public Profile Directory

"C:\Users\Hp\OneDrive\Videos\Screen Recordings\Screen Recording 2026-12-14 225905.mp4"

<img width="1892" height="962" alt="image" src="https://github.com/user-attachments/assets/a14c229e-ef0a-4e4a-8a65-99b595a77ace" />

<img width="1917" height="965" alt="image" src="https://github.com/user-attachments/assets/d9e839f1-f6ee-4446-a499-2395bc38d215" />

LinkSpace is a full-stack "Linktree" clone built with Laravel 13, Vue 3, and TypeScript. It allows users to create a personalized public profile page (`/u/username`) to showcase all their social and professional links in one place.

## 🚀 Key Technical Features

- **Public Routing:** Generates dynamic public URLs (`/u/{username}`) that are accessible without authentication.
- **Inline Editing:** Implemented seamless inline update forms using Inertia's `useForm` and Vue `ref` state, without needing to navigate to a separate edit page.
- **Security:** Utilizes Laravel Policies (`LinkPolicy`) to ensure users can only edit or delete links that belong to their own account.
- **Type Safety:** Built with strict TypeScript interfaces (`Link`, `Profile`) to ensure frontend data consistency.
- **Test-Driven:** Includes comprehensive feature tests covering link creation, public profile routing, and authorization policies.

## 🛠️ Tech Stack

- **Backend:** Laravel 13, PHP 8.5
- **Frontend:** Vue 3 (Composition API), TypeScript, Tailwind CSS, Inertia.js
- **Database:** MySQL
- **Testing:** Pest PHP

## 💻 Local Setup

1. Clone the repo: `git clone https://github.com/rushikeshkarad12-dev/linkspace-.git`
2. Install dependencies: `composer install` & `npm install`
3. Setup environment: `cp .env.example .env` & `php artisan key:generate`
4. Run migrations: `php artisan migrate`
5. Start the application:
    ```bash
    composer run dev
    ```
