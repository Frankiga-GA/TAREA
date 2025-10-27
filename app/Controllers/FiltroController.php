<?php

namespace App\Controllers;

class FiltroController extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    /**
     * Displays the publisher filter page.
     *
     * Instead of using generic variable names like `$query` or `$publishers`, this
     * method uses more descriptive names to improve readability. It also
     * highlights that the raw SQL query is intentionally separated into its
     * own variable, and the result set is collected before being passed to
     * the view. If you wish to evolve this further, you could switch to
     * CodeIgniter's query builder for better portability.
     */
    public function display()
    {
        // Compose the SQL statement to retrieve all publishers
        $sql = "SELECT * FROM publisher;";
        // Execute the query and capture the result
        $result = $this->db->query($sql);

        // Build the array of data passed to the view
        $viewData = [
            "publisherList" => $result->getResultArray(),
        ];

        // Render the view with the prepared data
        return view('filtro', $viewData);
    }
}
