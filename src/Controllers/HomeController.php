<?php

class HomeController
{
    public function index(): void
    {
        $newBouquets = Database::fetchAll(
            'SELECT * FROM bouquets WHERE is_published = TRUE ORDER BY created_at DESC LIMIT 5'
        );
        render('home', ['title' => 'О нас — Мята', 'newBouquets' => $newBouquets]);
    }

    public function contacts(): void
    {
        render('contacts', ['title' => 'Где нас найти — Мята']);
    }
}
