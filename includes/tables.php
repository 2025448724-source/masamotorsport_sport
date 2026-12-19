<?php
// Table definitions (match your phpMyAdmin designer). Used by the admin pages.
$STATUS = ['Pending', 'In Progress', 'Completed', 'Collected'];
$TABLES = [
 'customer' => ['label' => 'Customers', 'pk' => 'Customer_id', 'cols' => [
    'Customer_name'     => ['type' => 'text'],
    'Customer_phone'    => ['type' => 'text'],
    'Customer_email'    => ['type' => 'email'],
    'Address'           => ['type' => 'text'],
    'Username_customer' => ['type' => 'text'],
    'Password_customer' => ['type' => 'password'],
 ]],
 'staff' => ['label' => 'Staff', 'pk' => 'Staff_id', 'cols' => [
    'Staff_name'     => ['type' => 'text'],
    'Position'       => ['type' => 'text'],
    'Staff_phone'    => ['type' => 'text'],
    'Staff_email'    => ['type' => 'email'],
    'Username_staff' => ['type' => 'text'],
    'Password_staff' => ['type' => 'password'],
 ]],
 'vehicle' => ['label' => 'Vehicles', 'pk' => 'Vechicle_id', 'cols' => [
    'Customer_id' => ['type' => 'fk', 'table' => 'customer', 'key' => 'Customer_id', 'label' => 'Customer_name'],
    'Plat_No'     => ['type' => 'text'],
    'Brand'       => ['type' => 'text'],
    'Model'       => ['type' => 'text'],
 ]],
 'services' => ['label' => 'Services', 'pk' => 'Service_id', 'cols' => [
    'Service_name' => ['type' => 'text'],
    'Vehicle_id'   => ['type' => 'fk', 'table' => 'vehicle', 'key' => 'Vechicle_id', 'label' => "CONCAT(Plat_No,' - ',Brand,' ',Model)"],
    'Service_type' => ['type' => 'text'],
    'Price'        => ['type' => 'number'],
    'Duration'     => ['type' => 'datetime-local'],
 ]],
 'vechicle_status' => ['label' => 'Vehicle Status', 'pk' => 'Status_id', 'cols' => [
    'Vehicle_id' => ['type' => 'fk', 'table' => 'vehicle', 'key' => 'Vechicle_id', 'label' => "CONCAT(Plat_No,' - ',Brand,' ',Model)"],
    'Staff_id'   => ['type' => 'fk', 'table' => 'staff', 'key' => 'Staff_id', 'label' => 'Staff_name'],
    'Service_id' => ['type' => 'fk', 'table' => 'services', 'key' => 'Service_id', 'label' => 'Service_name'],
    'Date_in'    => ['type' => 'datetime-local'],
    'Date_out'   => ['type' => 'datetime-local'],
    'Status'     => ['type' => 'status'],
 ]],
];
