qa: csfix phpstan test

csfix:
	./vendor/bin/php-cs-fixer fix

phpstan:
	vendor/bin/phpstan analyse src tests --level=9

test:
	./vendor/bin/phpunit