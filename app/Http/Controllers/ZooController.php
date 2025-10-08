<?php

namespace App\Http\Controllers;

use App\Repositories\Beast\Interfaces\BeastRepositoryInterface;
use App\Services\Cage\Interfaces\CageServiceInterface;
use Illuminate\Http\Request;

class ZooController extends Controller
{

    public function index(
        CageServiceInterface $cageService,
        BeastRepositoryInterface $beastRepository,
    ): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
    {
        $cages = $cageService->getAllWithAnimals();
        $beastsCount = $beastRepository->getAllCount();

        return view('zoo.index', compact('cages', 'beastsCount'));
    }

}
