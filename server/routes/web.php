<?php
// 顧客管理
$router->register("getCustomers", "Customer", "getAll");
$router->register("newCustomer", "Customer", "create");
$router->register("removeCustomer", "Customer", "delete");
$router->register("updateCustomer", "Customer", "update");
$router->register("getCustomerById", "Customer", "getById");

// 鏡框管理
$router->register("getFrames", "Frame", "getAll");
$router->register("newFrame", "Frame", "create");
$router->register("removeFrame", "Frame", "delete");
$router->register("updateFrame", "Frame", "update");
$router->register("getFrameById", "Frame", "getById");

// 鏡片管理
$router->register("getLenses", "Lens", "getAll");
$router->register("newLens", "Lens", "create");
$router->register("removeLens", "Lens", "delete");
$router->register("updateLens", "Lens", "update");
$router->register("getLensById", "Lens", "getById");

// 訂單管理
$router->register("getOrders", "Order", "getAll");
$router->register("newOrder", "Order", "create");
$router->register("removeOrder", "Order", "delete");
$router->register("updateOrder", "Order", "update");
$router->register("getOrderById", "Order", "getById");
?>