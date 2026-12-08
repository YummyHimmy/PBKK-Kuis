<?php

namespace App\Controllers;

use App\Models\EventModel;
use App\Models\EventCategoryModel;

class Home extends BaseController
{
    public function index(): string
    {
        $eventModel = new EventModel();
        $categoryModel = new EventCategoryModel();

        $search   = $this->request->getGet('search');
        $category = $this->request->getGet('category');

        $events = $eventModel->publishedList($search, $category ? (int) $category : null);
        $categories = $categoryModel->findAll();

        return view('home', [
            'events'      => $events,
            'categories'  => $categories,
            'search'      => $search,
            'category'    => $category,
        ]);
    }
}