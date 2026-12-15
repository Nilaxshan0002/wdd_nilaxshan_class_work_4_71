<!--navigation bar for the admin logged pages -->

<nav class="navbar navbar-expand-sm navbar-dark mt-1 bg-dark container">
    <div class="container-fluid">
        <a class="navbar-brand" href="javascript:void(0)">Customer Panel</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mynavbar">
            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link" href="add_customer_1.php">Add Customer</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="view_customers.php">View Customers</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="customer_reports.php">Customer Reports</a>
                </li>

            </ul>

            <form class="d-flex">
                <input class="form-control me-2" type="text" placeholder="Search Customers">
                <button class="btn btn-primary" type="button">Search</button>
            </form>

        </div>
    </div>
</nav>
