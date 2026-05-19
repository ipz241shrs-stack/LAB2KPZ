<?php
require_once 'User.php';
require_once 'OrderProcessingSystem.php';
require_once 'SubscriptionProviders.php';
$crm = new OrderProcessingSystem();
$client1 = new User("Олексій");
$client2 = new User("Марія");
$crm->checkout($client1, new WebSite(), 'premium');
$crm->checkout($client2, new MobileApp(), 'domestic');
$crm->checkout($client1, new ManagerCall(), 'educational');
$crm->checkout($client2, new MobileApp(), 'educational');
$crm->showLog();