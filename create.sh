#!/bin/bash

read -p "Enter project name (e.g.: project_name): " project_name

#php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
#php -r "if (hash_file('sha384', 'composer-setup.php') === 'ed0feb545ba87161262f2d45a633e34f591ebb3381f2e0063c345ebea4d228dd0043083717770234ec00c5a9f9593792') { echo 'Installer verified'.PHP_EOL; } else { echo 'Installer corrupt'.PHP_EOL; unlink('composer-setup.php'); exit(1); }"
#php composer-setup.php
#php -r "unlink('composer-setup.php');"

php composer.phar create-project symfony/skeleton:"7.3.x" $project_name

mv composer.phar $project_name/
cd $project_name/

php composer.phar require webapp

mv ../.htaccess public/

php composer.phar require symfony/console
php composer.phar require symfony/security-bundle
php composer.phar require symfony/twig-bundle
php composer.phar require camilord/utilus

php bin/console make:user
php bin/console make:migration
php bin/console doctrine:migrations:migrate

php composer.phar require symfonycasts/verify-email-bundle
php bin/console make:registration-form
php bin/console security:hash-password

php composer.phar require --dev symfony/profiler-pack
