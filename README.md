# 🔗 LinkSpace - Public Profile Directory

<img width="1906" height="1007" alt="image" src="https://github.com/user-attachments/assets/3055e802-737f-40ca-bc44-48d5f2d948ad" />

<img width="1917" height="1022" alt="image" src="https://github.com/user-attachments/assets/6747519e-2e0b-4586-96bc-3dd343861b29" />


LinkSpace is a full-stack "Linktree" clone built with Laravel 13, Vue 3, and TypeScript. It allows users to create a personalized public profile page (`/u/username`) to showcase all their social and professional links in one place.

## 🚀 Key Technical Features
*   **Public Routing:** Generates dynamic public URLs (`/u/{username}`) that are accessible without authentication.
*   **Inline Editing:** Implemented seamless inline update forms using Inertia's `useForm` and Vue `ref` state, without needing to navigate to a separate edit page.
*   **Security:** Utilizes Laravel Policies (`LinkPolicy`) to ensure users can only edit or delete links that belong to their own account.
*   **Type Safety:** Built with strict TypeScript interfaces (`Link`, `Profile`) to ensure frontend data consistency.
*   **Test-Driven:** Includes comprehensive feature tests covering link creation, public profile routing, and authorization policies.

## 🛠️ Tech Stack
*   **Backend:** Laravel 13, PHP 8.5
*   **Frontend:** Vue 3 (Composition API), TypeScript, Tailwind CSS, Inertia.js
*   **Database:** MySQL
*   **Testing:** Pest PHP

## 💻 Local Setup
1. Clone the repo: `git clone https://github.com/rushikeshkarad12-dev/linkspace-.git`
2. Install dependencies: `composer install` & `npm install`
3. Setup environment: `cp .env.example .env` & `php artisan key:generate`
4. Run migrations: `php artisan migrate`
5. Start the application:
   ```bash
   composer run dev
