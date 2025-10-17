<?php

namespace App\Controller;

use App\Entity\CoffeeShop;
use App\Form\CoffeeShopType;
use App\Repository\CoffeeShopRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/coffee-shop')]
class CoffeeShopController extends AbstractController
{
    #[Route('/', name: 'app_coffee_shop_index')]
    public function index(CoffeeShopRepository $repo): Response
    {
        return $this->render('coffee_shop/show.html.twig', [
            'coffeeShops' => $repo->findAll(),
            'title' => 'Coffee Shops List',
        ]);
    }

    #[Route('/new', name: 'app_coffee_shop_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $coffeeShop = new CoffeeShop();
        $form = $this->createForm(CoffeeShopType::class, $coffeeShop);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($coffeeShop);
            $em->flush();
            return $this->redirectToRoute('app_coffee_shop_index');
        }

        return $this->render('coffee_shop/new.html.twig', [
            'form' => $form,
            'title' => 'Add New Coffee Shop',
        ]);
    }

    #[Route('/edit/{id}', name: 'app_coffee_shop_edit')]
    public function edit(Request $request, CoffeeShop $coffeeShop, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(CoffeeShopType::class, $coffeeShop);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            return $this->redirectToRoute('app_coffee_shop_index');
        }

        return $this->render('coffee_shop/edit.html.twig', [
            'form' => $form,
            'title' => 'Edit Coffee Shop',
        ]);
    }

    #[Route('/delete/{id}', name: 'app_coffee_shop_delete')]
    public function delete(CoffeeShop $coffeeShop, EntityManagerInterface $em): Response
    {
        $em->remove($coffeeShop);
        $em->flush();
        return $this->redirectToRoute('app_coffee_shop_index');
    }

    #[Route('/details/{id}', name: 'app_coffee_shop_details')]
    public function details(CoffeeShop $coffeeShop): Response
    {
        return $this->render('coffee_shop/details.html.twig', [
            'coffeeShop' => $coffeeShop,
        ]);
    }
}
