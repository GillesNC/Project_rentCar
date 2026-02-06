<?php

namespace App\Controller;

use App\Repository\VehicleRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use App\Form\SearchFormType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SearchController extends AbstractController
{
    #[Route('/search', name: 'search', methods: ['GET', 'POST'])]
    public function index(Request $request, VehicleRepository $vehicleRepository): Response
    {
        $vehicleResults = null;
        $form = $this->createForm(SearchFormType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $resultsByBrand = $vehicleRepository->findBy(['brand' => $data['search']]);
            $resultsByModel = $vehicleRepository->findBy(['model' => $data['search']]);
            $vehicleResults = array_merge($resultsByBrand, $resultsByModel);
        }

        return $this->render('search/index.html.twig', [
            'form' => $form->createView(),
            'vehicles' => $vehicleResults,
        ]);
    }
}
