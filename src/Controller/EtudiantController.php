<?php

namespace App\Controller; // <- IMPORTANT !

use App\Entity\Etudiant;
use App\Form\AddEditEtudiant;
use App\Repository\EtudiantRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;



final class EtudiantController extends AbstractController
{
    #[Route('/etudiant', name: 'app_etudiant')]
    public function index(): Response
    {
        return $this->render('etudiant/index.html.twig', [
            'controller_name' => 'EtudiantController',
        ]);
    }

     #[Route('/etudiant/list', name: 'app_etudiant_list')]
public function listEtudiant(): Response
{
    $etudiants = [
        [
            'id' => 1,
            'picture' =>'Sarra.jpg',
            'Nom' => 'Souidi',
            'Prenom' => 'Sarra',
            'age' => 22,
            'Classe' => '3A46',
            
        ],
        [
            'id' => 2,
             'picture' =>'Salma.jpg',
            'Nom' => 'XY',
            'Prenom' => 'Salma',
            'age' => 23,
            'Classe' => '3A46',
        ],
        [
            'id' => 3,
             'picture' =>'Ali.jpg',
            'Nom' => 'AZERTY',
            'Prenom' => 'Ali',
            'age' => 23,
            'Classe' => '3A46',
        ],
    ];

    return $this->render('etudiant/list.html.twig', [
        'etudiants' => $etudiants,
    ]);
}

 #[Route('/etudiant/search/{prenom}', name: 'app_etudiant_search')]
    public function etudiantSearch(string $prenom, EtudiantRepository $etudiantRepository): Response
    {
        // ⚠️ Correction ici : le champ doit correspondre au nom de la propriété dans ton Entité (Prenom)
        $etudiant = $etudiantRepository->findOneBy(['Prenom' => $prenom]);

        if (!$etudiant) {
            throw $this->createNotFoundException("Aucun étudiant trouvé avec le prénom : $prenom");
        }

        return $this->render('etudiant/show.html.twig', [
            'etudiant' => $etudiant,
        ]);
    }


     #[Route('/etudiant/add', name: 'app_etudiant_add')]
public function addEtudiant(EntityManagerInterface $em): Response
{
    $etudiant = new Etudiant(); // ici, c'est Etudiant, pas Author !
    $etudiant->setNom('Ben Salah');
    $etudiant->setPrenom('Salah');
    $etudiant->setAge(24);
    $etudiant->setClasse('3A45');
    $etudiant->setPicture('Salah.png'); // juste le nom du fichier

    $em->persist($etudiant);
    $em->flush();

    dd($etudiant);
}

#[Route('/etudiant/edit/{id}', name: 'app_etudiant_edit')]
public function editEtudiant(int $id, EtudiantRepository $etudiantRepository, EntityManagerInterface $em): Response
{
   
       $etudiant = $etudiantRepository->find($id);

    if (!$etudiant) {
        throw $this->createNotFoundException("etudiant avec l'ID $id non trouvé");
    }

    $etudiant->setNom('Ben Ali');
    $etudiant->setClasse('3A45');

    $em->persist($etudiant);
    $em->flush();

    dd(vars: $etudiant);
}

#[Route('/etudiant/delete/{id}', name: 'app_etudiant_delete')]
public function deleteEtudiant(int $id, EtudiantRepository $etudiantRepository, EntityManagerInterface $em): Response
{
    $etudiant = $etudiantRepository->find($id);

    if (!$etudiant) {
        throw $this->createNotFoundException("etudiant avec l'ID $id non trouvé");
    }

    $em->remove($etudiant);
    $em->flush();

    dd(vars: $etudiant); 
  

}

// Formulaire creation
#[Route('/etudiant/create', name: 'app_etudiant_create')]
public function createEtudiant(Request $request, EntityManagerInterface $em): Response
{
    $etudiant = new Etudiant();

    // Création du formulaire
    $form = $this->createForm(AddEditEtudiant::class, $etudiant);

    // Traiter la requête
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $em->persist($etudiant);
        $em->flush();

        // Redirection après création
        return $this->redirectToRoute('app_etudiant_list');
    }

    return $this->render('etudiant/form.html.twig', [
        'title' => 'Create a new Etudiant',
        'form' => $form->createView(),
    ]);

}

}
