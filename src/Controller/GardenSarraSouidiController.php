<?php

namespace App\Controller;

use App\Entity\GardenSarraSouidi;
use App\Form\GardenSarraSouidiType;
use App\Repository\GardenSarraSouidiRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/garden')]
class GardenSarraSouidiController extends AbstractController
{
    #[Route('/', name: 'app_garden_index')]
    public function index(GardenSarraSouidiRepository $repo): Response
    {
        return $this->render('garden_sarra_souidi/show.html.twig', [
            'gardens' => $repo->findAll(),
            'title' => 'GardenSarraSouidi',
            
        ]);
    }

    #[Route('/new', name: 'app_garden_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $garden = new GardenSarraSouidi();
        $form = $this->createForm(GardenSarraSouidiType::class, $garden);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($garden);
            $em->flush();
            return $this->redirectToRoute('app_garden_index');
        }

        return $this->render('garden_sarra_souidi/new.html.twig', [
            'form' => $form,
            'title' => 'Ajouter GardenSarraSouidi',
        ]);
    }

    #[Route('/edit/{id}', name: 'app_garden_edit')]
    public function edit(Request $request, GardenSarraSouidi $garden, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(GardenSarraSouidiType::class, $garden);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            return $this->redirectToRoute('app_garden_index');
        }

        return $this->render('garden_sarra_souidi/edit.html.twig', [
            'form' => $form,
            'title' => 'Modifier GardenSarraSouidi',
        ]);
    }

    #[Route('/delete/{id}', name: 'app_garden_delete')]
    public function delete(GardenSarraSouidi $garden, EntityManagerInterface $em): Response
    {
        $em->remove($garden);
        $em->flush();
        return $this->redirectToRoute('app_garden_index');
    }

    #[Route('/details/{id}', name: 'app_garden_details')]
    public function details(GardenSarraSouidi $garden): Response
    {
        return $this->render('garden_sarra_souidi/details.html.twig', [
            'garden' => $garden,
            'title' => 'Détails GardenSarraSouidi',
        ]);
    }
}
