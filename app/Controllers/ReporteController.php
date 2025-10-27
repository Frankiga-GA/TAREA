<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use Exception;
use Spipu\Html2Pdf\Html2Pdf;
use Spipu\Html2Pdf\Exception\Html2PdfException;
use Spipu\Html2Pdf\Exception\ExceptionFormatter;

class ReporteController extends BaseController
{
    /**
     * Holds the database connection used by report methods.
     *
     * The property is initialised in the constructor for reuse across
     * different report generation methods. Using a descriptive name like
     * `$dbConnection` makes it clear what the property represents.
     */
    protected $dbConnection;

    public function __construct()
    {
        // Establish a connection to the database at construction time
        $this->dbConnection = \Config\Database::connect();
    }

    /**
     * Generates a basic PDF using the "reporte1" view.
     *
     * This replaces the original `getReport1` method and uses more
     * meaningful variable names. It also captures the PDF generator in a
     * variable named `$pdf` to avoid confusion with the view data.
     */
    public function generateSimpleReport(): void
    {
        // Load the HTML content for the report
        $htmlContent = view('reportes/reporte1');

        // Instantiate the PDF generator
        $pdf = new Html2Pdf();
        $pdf->writeHTML($htmlContent);

        // Set the appropriate response headers and output the PDF
        $this->response->setHeader('Content-Type', 'application/pdf');
        $pdf->output();
    }

    /**
     * Creates a financial report in PDF format.
     *
     * The method assembles an array of sample products and passes it to the
     * report view. Variable names like `$reportData` and `$pdfGenerator`
     * improve readability and maintainability.
     */
    public function createFinanceReport(): void
    {
        $reportData = [
            'area'     => 'Finanzas',
            'autor'    => 'Angie Cubilla Mendoza',
            'productos' => [
                ['id' => 1, 'descripcion' => 'Monitor',   'precio' => 750],
                ['id' => 2, 'descripcion' => 'Impresora', 'precio' => 500],
                ['id' => 3, 'descripcion' => 'Webcam',    'precio' => 220],
            ],
        ];

        $htmlContent = view('reportes/reporte2', $reportData);

        try {
            $pdfGenerator = new Html2Pdf('P', 'A4', 'es', true, 'UTF-8');
            $pdfGenerator->writeHTML($htmlContent);

            // Define the headers and output the PDF
            $this->response->setHeader('Content-Type', 'application/pdf');
            $pdfGenerator->output('Reporte-Finanzas.pdf');
        } catch (Html2PdfException $e) {
            // If an exception occurs we try to clean and format the error
            if (isset($pdfGenerator)) {
                $pdfGenerator->clean();
            }
            $formatter = new ExceptionFormatter($e);
            echo $formatter->getMessage();
        }
    }

    /**
     * Creates a report of superheroes using a raw SQL query.
     *
     * This method was previously called `getReport3`. It now uses more
     * descriptive variable names and extracts the database connection from
     * the class property. While the SQL query is still written as raw
     * text, migrating to the query builder would be a logical next step.
     */
    public function createSuperheroReport(): void
    {
        $sql = <<<SQL
SELECT
  SH.id,
  SH.superhero_name,
  SH.full_name,
  PB.publisher_name,
  AL.alignment
FROM superhero SH
LEFT JOIN publisher PB ON SH.publisher_id = PB.id
LEFT JOIN alignment AL ON SH.alignment_id = AL.id
ORDER BY 4
LIMIT 150;
SQL;

        $result = $this->dbConnection->query($sql);
        $reportData = ['rows' => $result->getResultArray()];

        $htmlContent = view('reportes/reporte3', $reportData);

        try {
            $pdf = new Html2Pdf('P', 'A4', 'es', true, 'UTF-8');
            $pdf->writeHTML($htmlContent);
            $this->response->setHeader('Content-Type', 'application/pdf');
            $pdf->output('Reporte-superhero.pdf');
        } catch (Html2PdfException $e) {
            if (isset($pdf)) {
                $pdf->clean();
            }
            $formatter = new ExceptionFormatter($e);
            echo $formatter->getMessage();
        }
    }

    /**
     * Generates a report filtered by publisher name.
     *
     * This method replaces `getReporte4` and utilises more descriptive
     * variable names throughout. It expects a POST parameter named
     * `publisher` and returns a PDF of the filtered results.
     */
    public function generatePublisherReport(): void
    {
        $publisherName = $this->request->getPost('publisher');

        // Build and execute the query using the CodeIgniter query builder
        $builder = $this->dbConnection->table('view_superhero_info');
        $result  = $builder->where('publisher_name', $publisherName)->get();

        $viewData = [
            'rows' => $result->getResultArray(),
        ];

        $htmlContent = view('reportes/reporte4', $viewData);

        try {
            $pdf = new Html2Pdf('P', 'letter', 'es', true, 'UTF-8');
            $pdf->writeHTML($htmlContent);
            $this->response->setHeader('Content-Type', 'application/pdf');
            $pdf->output('Reporte4.pdf');
        } catch (Html2PdfException $e) {
            if (isset($pdf)) {
                $pdf->clean();
            }
            $formatter = new ExceptionFormatter($e);
            echo $formatter->getMessage();
        }
    }
}


