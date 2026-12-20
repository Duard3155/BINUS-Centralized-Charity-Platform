# Binus Centralized Charity Hub Platform
A charity hub website where binusian students can contribute to different charities

** Publshed Website Link
https://binus-centralized-charity-platform.ethiodeploy.app 

Note: 

Since we used a free web host EthioDeploy, the website link will go to sleep after a period of inactivity. Please contact us if that happens so we can activate it again.

note: 
since we used a free web host EthioDeploy, the website link will go to sleep after a period of inactivity. Please contact us if that happens

## Objective
We made a charity hub website to help charity organizer reach to BINUS students more effectively. By having a central hub for charities, BINUS student can contribute to those charities that is also helped by the BINUS as the main administrator.

## Features:
- User can register or login as admin or student.
- User can update their information in the profile page
- User can view multiple charity events that is currently active.
- User can search specific charity based on the keyword provided.
- Student can contribute to the charity by paying with fund that they choose. The contribution will be saved inside the database with their account and can be viewed on the profile page.
- The charity's total collected fund can be seen as a progress bar. 
- Admin can create, update, and delete organizations and charity events

## Pages
- Dashboard page: the main hub where multiple charities can be viewed.
- Profile page: the user's page to view and update the information.
- Charity Details page: the charity's information and a button to lead to the payment page.
- Payment Page: the payment page for logged in user to fund the charity.
- Receipt Page: the receipt page which will appeared after paying successfully 
- SignUp/Login Page: the register or login page for the users
- Admin Dashboard page: a dashboard for admins to manage the charities and organization

## How To Setup:
1. Open XAMPP Control Panel
2. Start both Apache and MySQL
3. Navigate to explorer > htdocs 
4. In terminal, git clone https://github.com/Duard3155/BINUS-Centralized-Charity-Platform.git
5. php artisan migrate
6. php artisan serve
7. npm run dev

In order to make the data appear, do the following in a separate terminal to seed the data into the local MySQL database:

1. php artisan db:seed
2. php artisan storage:link (connects those sample datas from public/storage to storage/app/public so it allows images to be accessed through the browser)

## How to login using dummy accounts:
Login as admin
username: admin@gmail.com
password: admin123

Login as student
username: john@binus.ac.id
password: password123

Table Relationships:
https://docs.google.com/document/d/1zXSMOtGaru2Mc7tcaSyE9tp-clX6MZah9u1dB4OcQ0E/edit?usp=sharing

Group Members : 
- Georgius Brandon Oswaldo Cahyadi  - 2802407465
- Duard Elbert                      - 2802405642
- Daniel Amarta                     - 2802500524
- Devin Farrel                      - 2802525792
