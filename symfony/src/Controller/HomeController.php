<?php

namespace App\Controller;

use App\Entity\Vehicle;
use App\Form\FilterFormType;
use App\Repository\CategoryRepository;
use App\Repository\VehicleRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'home', methods: ['GET'])]
    public function index(VehicleRepository $vehicleRepository): Response
    {
        $publicVehicles = $vehicleRepository->findBy(['isAvailable' => true]);
        $lastVehicles = array_slice($publicVehicles, 0, 6);

        return $this->render('home/index.html.twig', [
            'lastVehicles' => $lastVehicles,
        ]);
    }

    #[Route('/vehicles', name: 'public_vehicles')]
    public function allPublicVehicles(Request $request, VehicleRepository $vehicleRepository, CategoryRepository $categoryRepository): Response
    {
        $publicVehicles = $vehicleRepository->findBy(['isAvailable' => true]);

        $form = $this->createForm(FilterFormType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $category = $data['category'];

            $vehicles = $vehicleRepository->findBy(['category' => $category]);

            return $this->render('home/publicVehicle.html.twig', [
                'vehicles' => $vehicles,
                'form' => $form,
            ]);
        }

        return $this->render('home/publicVehicle.html.twig', [
            'publicVehicles' => $publicVehicles,
            'form' => $form,
        ]);
    }

    #[Route('/vehicles/{id}', name: 'detail_vehicle', methods: ['GET'])]
    public function detailVehicle(Vehicle $vehicle): Response
    {
        return $this->render('home/detailVehicle.html.twig', [
            'vehicle' => $vehicle,
        ]);
    }

}
