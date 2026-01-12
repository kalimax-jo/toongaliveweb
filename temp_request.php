<?php
require __DIR__.'/bootstrap/autoload.php';
 = require __DIR__.'/bootstrap/app.php';
 = ->make(Illuminate\\Contracts\\Http\\Kernel::class);
 = Illuminate\\Http\\Request::create('/api/categories/beverage/products','GET',[],[],[],['HTTP_ACCEPT' => 'application/json']);
 = ->handle();
echo ->getContent();
->terminate(, );
