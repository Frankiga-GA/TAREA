<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use Spipu\Html2Pdf\Html2Pdf;
use Spipu\Html2Pdf\Exception\Html2PdfException;
use Spipu\Html2Pdf\Exception\ExceptionFormatter;

/**
 * Controller responsible for handling search-related PDF generation.
 *
 * This class was created to replace the original script-like implementation
 * found in the repository. It defines a proper namespace, extends the
 * `BaseController` class and wraps the logic inside a method. Variable
 * names have been updated to be more descriptive and the database
 * connection is established locally within the method.
 */
class BusquedaController extends BaseController
{
    public function pdf(): void
    {
        $searchTerm = $this->request->getPost('q');

        
        if (empty($searchTerm)) {
            return redirect()->to('/busqueda');
        }

    
        $db      = \Config\Database::connect();
        $builder = $db->table('superhero');
        $builder->like('superhero_name', $searchTerm);
        $results = $builder->get()->getResultArray();

        $viewData = [
            'rows'   => $results,
            'search' => $searchTerm,
        ];

        
        $htmlContent = view('busqueda_pdf', $viewData);

        try {
           
            $pdf = new Html2Pdf('P', 'A4', 'es', true, 'UTF-8');
            $pdf->writeHTML($htmlContent);

            $this->response->setHeader('Content-Type', 'application/pdf');
            $pdf->output("Busqueda_{$searchTerm}.pdf");
        } catch (Html2PdfException $e) {
            if (isset($pdf)) {
                $pdf->clean();
            }
            $formatter = new ExceptionFormatter($e);
            echo $formatter->getMessage();
        }
    }
}