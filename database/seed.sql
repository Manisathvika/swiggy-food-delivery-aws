USE swiggy;

INSERT INTO restaurants (name, description, image) VALUES
('Paradise Biryani', 'Famous Hyderabadi Biryani', 'paradise.jpg'),
('Pizza Palace', 'Fresh and delicious pizzas', 'pizza.jpg'),
('Burger House', 'Tasty burgers and fries', 'burger.jpg');

INSERT INTO menu_items (restaurant_id, name, description, price, image) VALUES
(1, 'Chicken Biryani', 'Traditional Hyderabadi chicken biryani', 250.00, 'biryani.jpg'),
(1, 'Veg Biryani', 'Delicious vegetable biryani', 180.00, 'veg-biryani.jpg'),
(2, 'Margherita Pizza', 'Classic cheese pizza', 199.00, 'pizza.jpg'),
(2, 'Farmhouse Pizza', 'Loaded vegetable pizza', 299.00, 'farmhouse.jpg'),
(3, 'Classic Burger', 'Fresh vegetable burger', 149.00, 'burger.jpg'),
(3, 'Cheese Burger', 'Burger with extra cheese', 199.00, 'cheese-burger.jpg');