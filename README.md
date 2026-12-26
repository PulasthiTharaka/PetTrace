# PetTrace

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![CodeIgniter 3](https://img.shields.io/badge/CodeIgniter_3-EF4223?style=for-the-badge&logo=codeigniter&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap 5](https://img.shields.io/badge/Bootstrap_5-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![jQuery](https://img.shields.io/badge/jQuery-0769AD?style=for-the-badge&logo=jquery&logoColor=white)

A web app for finding lost pets. Owners post a "lost pet" poster with a photo, an admin approves it, and visitors browse the approved posters by category.

> **Team project, January 2024.** This is a fork of [DahamiSathsarani/PetTrace](https://github.com/DahamiSathsarani/PetTrace). See [Team](#team) for who did what.

## Features

- Home page with approved posters, grouped by pet category
- Poster details: photo, breed, colour, description and the date the pet was lost
- Sign up with a profile picture, and sign in with hashed passwords
- User dashboard and a form for adding posters
- Profile page with the user's own posters, and a form for editing the profile
- Admin dashboard for approving new posters

## Screenshots

![Home page with pet categories and posters](docs/images/home.png)

| Poster details | Profile |
|---|---|
| ![Details of a lost dog](docs/images/poster-details.png) | ![Profile page with the user's posters](docs/images/profile.png) |

| Add a poster | Admin approval |
|---|---|
| ![Form for adding a lost pet poster](docs/images/add-poster.png) | ![Admin dashboard with a poster waiting for approval](docs/images/admin-approval.png) |

The screenshots use sample data.

## Tech stack

| Area | Tools |
|---|---|
| Back end | PHP 8, CodeIgniter 3 |
| Front end | Bootstrap 5, jQuery |
| Database | MySQL or MariaDB |

## Project structure

```
application/controllers/   Home, User, Post and Category pages and JSON endpoints
application/models/        Database queries
application/views/         Pages, with jQuery for form and dashboard requests
assets/images/             Images used by the pages
database/schema.sql        Tables and starter categories
system/                    CodeIgniter 3.1.13
uploads/                   Uploaded profile and pet pictures
```

## Getting started

You need PHP 8.0 with the `mysqli` extension, MySQL or MariaDB, and Apache. WAMP or XAMPP includes all of them.

1. Clone the project into your web root (`www` in WAMP, `htdocs` in XAMPP). Keep the folder name `PetTrace` and port 80, because the pages call `http://localhost/PetTrace` directly.

   ```bash
   git clone https://github.com/PulasthiTharaka/PetTrace.git
   ```

2. Create the database:

   ```bash
   mysql -u root -p < PetTrace/database/schema.sql
   ```

3. If your MySQL user is not `root` with an empty password, change `application/config/database.php`.
4. Open <http://localhost/PetTrace/index.php/homepage> and sign up.

New accounts are ordinary users. To make the first account an admin, run:

```sql
UPDATE pettrace.users SET role_id = 1 WHERE user_id = 1;
UPDATE pettrace.user_roles_mapping SET role_id = 1 WHERE user_id = 1;
```

## Known limitations

This is a learning project, so do not put it online as it is:

- Apart from editing a profile, the server does not check who is signed in, so anyone can call the endpoints that approve posters or delete users.
- The Contact, Forgot password, Add Admin and Users buttons do not work yet.

## Team

| Member | Work |
|---|---|
| [Dahami Sathsarani](https://github.com/DahamiSathsarani) | Project owner and main developer |
| Kavindu Chathuranga | Developer |
| [Pulasthi Tharaka](https://github.com/PulasthiTharaka) | Sign-in and session fixes, work on the user dashboard, profile and add-poster pages, and PHP version fixes. Later fixed profile editing and added this README and the database script |

CodeIgniter is used under the [MIT License](license.txt).
