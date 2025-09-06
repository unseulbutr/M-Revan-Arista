# TODO List for Restaurant Order Application

## 1. Database and Models
- [ ] Fix order_items migration: add order_id, menu_id, quantity, subtotal fields
- [ ] Add relationships in Order model: hasMany OrderItems
- [ ] Add relationships in OrderItem model: belongsTo Order, belongsTo Menu
- [ ] Update Menu model: fix OrderItem class reference if needed

## 2. Controllers
- [ ] Implement MenuController: store, edit, update, destroy methods with validation
- [ ] Implement OrderController: index, create, store, show methods with order creation and item handling
- [ ] Add validation rules: customer_name required, table_number numeric, at least one menu item

## 3. Views
- [ ] Update welcome.blade.php: fix Bootstrap link, add proper layout
- [ ] Create menu/index.blade.php: display menus with "Pesan" button, Bootstrap styling
- [ ] Create menu/create.blade.php: form for adding menu
- [ ] Create menu/edit.blade.php: form for editing menu
- [ ] Create order/index.blade.php: list all orders with details
- [ ] Create order/create.blade.php: order form with menu selection, quantity, total calculation
- [ ] Create order/show.blade.php: order details with items

## 4. Routes
- [ ] Add resource routes for menus and orders
- [ ] Add custom routes if needed

## 5. Testing and Validation
- [ ] Run migrations
- [ ] Test CRUD operations
- [ ] Test order creation with multiple items
- [ ] Validate forms

## 6. Bonus (Optional)
- [ ] Add PDF receipt generation for orders
