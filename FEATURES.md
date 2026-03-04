# SmartFinance Tracker 💰

A professional, full-featured personal finance management system built with Laravel, Bootstrap 5, and MySQL.

## 🎯 Features

### 📊 Dashboard
- Real-time financial summary cards
- Total income, expenses, savings, and balance overview
- Recent transactions display
- Quick-add buttons for income/expense entries
- Savings goals progress visualization

### 💵 Income Management
- Create, read, update, delete (CRUD) income records
- Pre-defined income categories (Salary, Business, Investment, Freelance, Bonus, Gift, Other)
- Date tracking and descriptions
- Income history with pagination
- View detailed income transactions

### 💳 Expense Management
- Full CRUD operations for expenses
- Flexible expense categories (Food, Bills, Transportation, Rent, Entertainment, Healthcare, Education, Shopping, Other)
- Track spending with detailed descriptions
- Expense history and statistics
- View expense details

### 🏦 Savings Goals
- Create and manage savings goals
- Set target amounts and deadlines
- Track goal progress with visual progress bars
- Monitor current amount vs target
- Mark goals as completed
- Status tracking (Active/Completed)

### 💡 Budget Management
- Create budgets for specific categories
- Set budget limits (daily, weekly, monthly, yearly)
- Track spending against budgets
- Visual progress indicators (green/yellow/red)
- Remaining budget display
- Budget history and adjustments

### 📈 Financial Reports
- 12-month income and expense overview
- Interactive line charts with Chart.js
- Monthly summary statistics
- Detailed monthly breakdowns
- CSV export functionality
- Custom date range filtering

### 🔐 User Authentication
- Secure registration system
- Login and password management
- User-specific data isolation
- Password hashing and validation
- CSRF protection

### 🎨 User Interface
- Clean, modern Bootstrap 5 design
- Responsive layout (mobile-friendly)
- Intuitive navigation sidebar
- Professional color scheme
- Font Awesome icons throughout
- Alert and notification system

## 🛠️ Tech Stack

- **Backend**: Laravel 12.53.0
- **Database**: MySQL
- **Frontend**: Blade Templates
- **CSS Framework**: Bootstrap 5.3.0
- **Icons**: Font Awesome 6.4.0
- **Charts**: Chart.js
- **Server**: XAMPP (PHP)

## 📋 Database Schema

### Tables
- `users` - User accounts and authentication
- `incomes` - Income records with categories
- `expenses` - Expense records with categories
- `savings` - Savings goals with progress tracking
- `budgets` - Budget limits by category
- Plus Laravel's default tables (cache, jobs, etc.)

## 🚀 Installation & Setup

### Prerequisites
- XAMPP with PHP 8.2+
- Composer
- MySQL

### Quick Start

```bash
# Navigate to project directory
cd C:\xampp\htdocs\run\tracker

# Install dependencies
composer install

# Generate app key
php artisan key:generate

# Run migrations
php artisan migrate

# Seed database with sample data
php artisan db:seed

# Start development server
php artisan serve
```

Then open: **http://127.0.0.1:8000**

### Demo Credentials
- **Email**: demo@finance.local
- **Password**: password123

## 📱 Available Routes

### Authentication
- `GET /login` - Login page
- `POST /login` - Login submission
- `GET /register` - Registration page
- `POST /register` - Register new user
- `POST /logout` - Logout user

### Dashboard & Main
- `GET /` - Landing page
- `GET /dashboard` - Dashboard (requires auth)

### Income Management
- `GET /incomes` - List all incomes
- `GET /incomes/create` - Create income form
- `POST /incomes` - Store new income
- `GET /incomes/{income}` - View income details
- `GET /incomes/{income}/edit` - Edit income form
- `PUT /incomes/{income}` - Update income
- `DELETE /incomes/{income}` - Delete income

### Expense Management
- `GET /expenses` - List all expenses
- `GET /expenses/create` - Create expense form
- `POST /expenses` - Store new expense
- `GET /expenses/{expense}` - View expense details
- `GET /expenses/{expense}/edit` - Edit expense form
- `PUT /expenses/{expense}` - Update expense
- `DELETE /expenses/{expense}` - Delete expense

### Savings Management
- `GET /savings` - List all savings goals
- `GET /savings/create` - Create savings goal form
- `POST /savings` - Store new savings goal
- `GET /savings/{saving}` - View savings goal details
- `GET /savings/{saving}/edit` - Edit savings goal form
- `PUT /savings/{saving}` - Update savings goal
- `DELETE /savings/{saving}` - Delete savings goal

### Budget Management
- `GET /budgets` - List all budgets
- `GET /budgets/create` - Create budget form
- `POST /budgets` - Store new budget
- `GET /budgets/{budget}` - View budget details
- `GET /budgets/{budget}/edit` - Edit budget form
- `PUT /budgets/{budget}` - Update budget
- `DELETE /budgets/{budget}` - Delete budget

### Reports
- `GET /reports` - View 12-month financial overview
- `GET /reports/monthly` - View detailed monthly report
- `POST /reports/export` - Export transactions as CSV

## 📊 Sample Data

The database includes:
- 4 pre-created user accounts
- 70 sample income records
- 140 sample expense records
- 18 sample savings goals
- Budgets for various categories

Perfect for testing and exploring features!

## 🔒 Security Features

- **CSRF Protection**: All forms protected with CSRF tokens
- **Password Hashing**: User passwords hashed with bcrypt
- **User Authentication**: Laravel's built-in auth system
- **Authorization**: Controllers verify user ownership of records
- **Input Validation**: All inputs validated server-side
- **SQL Injection Prevention**: Eloquent ORM parameterized queries

## 🎯 Project Structure

```
tracker/
├── app/
│   ├── Http/Controllers/
│   │   ├── DashboardController.php
│   │   ├── IncomeController.php
│   │   ├── ExpenseController.php
│   │   ├── SavingsController.php
│   │   ├── BudgetController.php
│   │   └── ReportController.php
│   └── Models/
│       ├── User.php
│       ├── Income.php
│       ├── Expense.php
│       ├── Saving.php
│       └── Budget.php
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
├── resources/views/
│   ├── layouts/
│   ├── dashboard.blade.php
│   ├── landing.blade.php
│   ├── incomes/
│   ├── expenses/
│   ├── savings/
│   ├── budgets/
│   ├── reports/
│   └── auth/
└── routes/
    ├── web.php
    └── auth.php
```

## 📈 Key Metrics Tracked

- **Total Income**: Aggregate of all income sources
- **Total Expenses**: Sum of all spending
- **Total Savings**: Combined savings goal progress
- **Account Balance**: Income minus expenses
- **Budget Status**: Spending vs budget limits
- **Savings Progress**: Current vs target amounts

## 🎓 Learning Resources

This project demonstrates:
- MVC architecture pattern
- Eloquent ORM and relationships
- Laravel migrations and seeders
- Blade templating
- Form validation
- CRUD operations
- User authentication
- Data visualization with Chart.js
- Responsive Bootstrap design
- RESTful routing

## 🔄 Workflow Example

1. **Register/Login** → Create account or sign in
2. **Dashboard** → View financial snapshot
3. **Add Transactions** → Record income and expenses
4. **Set Budgets** → Create category-based spending limits
5. **Create Goals** → Set savings targets with deadlines
6. **Monitor Progress** → Track statistics and progress bars
7. **Generate Reports** → View detailed financial reports
8. **Export Data** → Download CSV for external analysis

## 🚀 Next Steps / Future Enhancements

Potential features to add:
- [ ] Dark mode toggle
- [ ] Transaction search/filter
- [ ] Activity logs
- [ ] Email notifications
- [ ] Recurring transactions
- [ ] Budget alerts when overspent
- [ ] PDF report generation
- [ ] Multi-currency support
- [ ] Data import from CSV
- [ ] Account sharing (family budgets)
- [ ] Mobile app version
- [ ] Advanced analytics
- [ ] Time period comparisons
- [ ] Budget templates

## 📝 Notes

- All times are stored in UTC
- Amounts are stored as decimal(12,2) for precision
- User data is completely isolated by user_id
- Dates are formatted using Carbon
- Charts update dynamically with real data

## 🐛 Troubleshooting

**Issue**: Routes not found
- **Solution**: Make sure migrations are run with `php artisan migrate`

**Issue**: Login page not styling
- **Solution**: Clear browser cache and reload

**Issue**: Charts not displaying
- **Solution**: Verify Chart.js CDN is accessible (check browser console)

## ✨ Credits

Built with:
- Laravel Framework
- Bootstrap CSS Framework
- Chart.js for visualizations
- Font Awesome Icons

## 📄 License

Open source - Use freely for learning and development purposes.

---

**Happy Finance Tracking! 💰📊**
