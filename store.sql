-- 1. Users Table
-- Essential for Sign in, Sign up, and Age verification [cite: 18, 19, 20]
CREATE TABLE Users (
    UserID INT AUTO_INCREMENT PRIMARY KEY,
    Username VARCHAR(50) NOT NULL UNIQUE,
    Password VARCHAR(255) NOT NULL,
    DateOfBirth DATE NOT NULL
);

-- 2. Consolidated Drinks Table
-- Combines Drink, Beer, Seltzer, and Wine into one table [cite: 13, 14, 15, 16]
CREATE TABLE Drinks (
    DrinkID INT AUTO_INCREMENT PRIMARY KEY,
    Name VARCHAR(100) NOT NULL,
    Manufacturer VARCHAR(100),
    Price DECIMAL(10, 2) NOT NULL,
    Type ENUM('Beer', 'Seltzer', 'Wine') NOT NULL,
    InStock BOOLEAN DEFAULT TRUE,
    ABV DECIMAL(4, 2),        -- Used by all three types [cite: 14, 15, 16]
    Flavor VARCHAR(50),      -- Used by all three types [cite: 14, 15, 16]
    Classification VARCHAR(20), -- Specific to Beer (Lager/Ale) [cite: 14]
    Color VARCHAR(20),       -- Specific to Wine [cite: 16]
    Taste VARCHAR(20),       -- Specific to Wine (Sweet/Dry) [cite: 16]
    Age INT                  -- Specific to Wine [cite: 16]
);

-- 3. Shopping Cart Table
-- Necessary to fulfill the "Add to shopping cart" operation [cite: 9, 20]
CREATE TABLE ShoppingCart (
    CartID INT AUTO_INCREMENT PRIMARY KEY,
    UserID INT,
    DrinkID INT,
    Quantity INT DEFAULT 1,
    FOREIGN KEY (UserID) REFERENCES Users(UserID),
    FOREIGN KEY (DrinkID) REFERENCES Drinks(DrinkID)
);