# 5th Semester Web Programming Group Project

Group Members : 
- Georgius Brandon Oswaldo Cahyadi  - 2802407465
- Duard Elbert                      - 2802405642
- Daniel Amarta                     - 2802500524
- Devin Farrel                      - 2802525792

## Web Project Topic:
Binus Centralized Charity Platform
-> A charity hub website where binusian students can contribute to different charities

Table Relations:
https://docs.google.com/document/d/1zXSMOtGaru2Mc7tcaSyE9tp-clX6MZah9u1dB4OcQ0E/edit?usp=sharing

Extra:

Terminal commands that were used for making the seeder, controller, and migrations files:

php artisan make:seeder StudentSeeder
php artisan make:seeder OrganizationSeeder
php artisan make:seeder CharitySeeder
php artisan make:seeder ContributorSeeder

php artisan make:controller StudentController --resource
php artisan make:controller OrganizationController --resource
php artisan make:controller CharityController --resource
php artisan make:controller ContributorController --resource

php artisan make:model Student -m
php artisan make:model Organization -m
php artisan make:model Charity -m
php artisan make:model Contributor -m