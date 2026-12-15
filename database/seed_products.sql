
START TRANSACTION;

INSERT INTO categories (title) VALUES ('Batteries'); SET @batteries = LAST_INSERT_ID();
INSERT INTO categories (title) VALUES ('Chargers'); SET @chargers = LAST_INSERT_ID();
INSERT INTO categories (title) VALUES ('Audio'); SET @audio = LAST_INSERT_ID();
INSERT INTO categories (title) VALUES ('Accessories'); SET @accessories = LAST_INSERT_ID();
INSERT INTO categories (title) VALUES ('Gadgets'); SET @gadgets = LAST_INSERT_ID();

INSERT INTO products (name, description, image, price, category_id) VALUES
('CR2032 x5', 'Pack of 5 CR2032 3V lithium coin cell batteries.', 'item_01/1.webp', 1200, @batteries),
('AA Alkaline x4', 'Pack of 4 AA alkaline batteries, 2600 mAh.', 'item_02/1.webp', 1500, @batteries),
('AAA Ultra x4', 'Pack of 4 AAA 1.5V ultra alkaline batteries.', 'item_03/1.webp', 1300, @batteries),
('18650 Li-ion', 'StarCell 18650 Li-ion rechargeable battery, 3000 mAh, 3.7V, 6A.', 'item_04/1.webp', 2500, @batteries),
('Fast Charger', 'Fast wall charger for Android and iPhone with a 1 m cable.', 'item_05/1.webp', 4500, @chargers),
('USB-C Cable', 'Fast charging USB-A to USB-C cable.', 'item_06/1.webp', 1800, @chargers),
('Wireless Pad', 'UGREEN 15W wireless charging pad.', 'item_07/1.webp', 7900, @chargers),
('Power Bank 10K', 'Slim 10000 mAh power bank with two USB outputs.', 'item_08/1.webp', 8500, @chargers),
('Car Charger 30W', 'Fast car charger, USB QC3.0 and Type-C PD, 30W.', 'item_15/1.webp', 3900, @chargers),
('Gaming Earbuds', 'TWS gaming earbuds with 45 ms latency and up to 50 hours of play.','item_09/1.webp', 9900, @audio),
('BT Speaker', 'Portable wireless Bluetooth speaker, up to 12 hours of music.', 'item_16/1.webp', 11900, @audio),
('Gaming Mouse', 'Wireless RGB gaming mouse, 3200 dpi.', 'item_10/1.webp', 6500, @accessories),
('BT Keyboard', 'Slim wireless keyboard with 7-colour backlight.', 'item_11/1.webp', 10900, @accessories),
('USB Flash 64GB', 'Kingston 64 GB USB 3.1 flash drive.', 'item_13/1.webp', 3500, @accessories),
('microSD 128GB', 'Kingston 128 GB microSD card, class 10, with SD adapter.', 'item_14/1.webp', 5900, @accessories),
('Mouse Pad XL', 'Large non-slip desk mouse pad, 1200 x 600 mm.', 'item_18/1.webp', 4900, @accessories),
('LED Desk Lamp', 'Foldable LED desk lamp with 3 light modes.', 'item_12/1.webp', 8900, @gadgets),
('Smart Watch', 'Smart watch with sports modes, health tracking and notifications.','item_17/1.webp', 14900, @gadgets),
('Power Strip', 'Surge-protected power strip with USB ports.', 'item_19/1.webp', 6900, @gadgets),
('USB Desk Fan', 'Compact USB desk fan with metal blades.', 'item_20/1.webp', 5500, @gadgets);

COMMIT;
