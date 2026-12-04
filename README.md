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

## How To Setup:
Only for appearing the data so it can be seeded to your local phpmyadmin

1. php artisan migrate

2. php artisan db:seed

3. php artisan storage:link (connects those sample datas from public/storage to storage/app/public so it allows images to be accessed through the browser)

the location for image samples like logo, student profile, and charity hero is on storage/public/charities, /profiles, /organizations