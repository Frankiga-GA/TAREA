<?php

namespace App\Models;

use CodeIgniter\Model;
class Superhero extends Model
{
    /**
     * The database table associated with this model.
     *
     * Explicitly defining the table name improves clarity when the
     * convention-based name does not match, and allows the query
     * builder to automatically use this table.
     *
     * @var string
     */
    protected $table = 'superhero';

    /**
     * Searches superheroes by their name.
     *
     * This helper method wraps a simple LIKE query to find superheroes
     * whose names contain the given term. It returns an array of
     * results rather than a query object for easier consumption.
     *
     * @param string $term Partial name of the superhero to search for
     *
     * @return array
     */
    public function searchByName(string $term): array
    {
        return $this
            ->like('superhero_name', $term)
            ->findAll();
    }

    /**
     * Retrieves all superheroes along with their publisher and alignment.
     *
     * This method illustrates how joins can be encapsulated within the
     * model, keeping controllers slim. It returns a result set containing
     * the superhero details, publisher name and alignment description.
     *
     * @return array
     */
    public function getAllWithPublisher(): array
    {
        return $this
            ->select('superhero.id, superhero.superhero_name, superhero.full_name, publisher.publisher_name, alignment.alignment')
            ->join('publisher', 'publisher.id = superhero.publisher_id', 'left')
            ->join('alignment', 'alignment.id = superhero.alignment_id', 'left')
            ->orderBy('publisher.publisher_name')
            ->limit(150)
            ->findAll();
    }
}