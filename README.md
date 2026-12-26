# Inventory

RESTful API for managing an automotive spare parts store, including product inventory, suppliers, purchases, sales transactions, and stock movements.

## Features

### Authentication & Authorization
- User authentication
- Role-based access control (Admin and Cashier)
- Protected API endpoints

### Product Management
- Create, retrieve, update, and delete products
- Manage product categories
- Product SKU management
- Product search and filtering
- Low-stock monitoring

### Supplier Management
- Manage supplier information
- Track product suppliers

### Customer Management
- Manage customer information
- Support transactions with or without registered customers

### Inventory Management
- Track current product stock
- Record incoming and outgoing stock
- Maintain stock movement history
- Prevent negative stock

### Purchase Management
- Record purchases from suppliers
- Manage purchase details
- Automatically increase inventory after purchases

### Sales Management
- Create sales transactions
- Manage transaction details
- Automatically decrease inventory after sales
- Generate invoice numbers
- Calculate transaction totals

### Reports
- Sales reports
- Inventory reports
- Stock movement reports
- Best-selling products
- Low-stock products

## Tech Stack

- **Backend:** [Technology]
- **Database:** [Database]
- **Authentication:** [Authentication Method]
- **API Architecture:** RESTful API

## Database Structure

| Table | Description |
|---|---|
| users | Stores admin and cashier accounts |
| categories | Stores product categories |
| suppliers | Stores supplier information |
| products | Stores spare parts information |
| customers | Stores customer information |
| purchases | Stores purchase transactions |
| purchase_items | Stores purchased product details |
| transactions | Stores sales transactions |
| transaction_items | Stores sold product details |
| stock_movements | Records inventory changes |

## Getting Started

### Prerequisites

- [Required runtime]
- [Database]
- [Package manager]

### Installation

1. Clone the repository:

   ```bash
   git clone [repository-url]
   cd inventory
   ```

2. Install dependencies:

   ```bash
   [install-command]
   ```

3. Configure environment variables:

   ```bash
   cp .env.example .env
   ```

4. Run database migrations:

   ```bash
   [migration-command]
   ```

5. Start the application:

   ```bash
   [start-command]
   ```

## API Documentation

API documentation will be available at:

```text
[API documentation URL]
```

## Project Goals

This project is built as a backend development practice project to explore:

- RESTful API design
- Relational database design
- Database transactions
- Inventory and stock management
- Authentication and authorization
- Data validation and error handling
- Pagination, searching, and filtering
- Business logic implementation

## License

This project is intended for learning and portfolio purposes.