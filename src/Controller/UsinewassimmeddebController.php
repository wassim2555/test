<?php

namespace App\Controller;

use App\Entity\Usinewassimmeddeb;
use App\Form\UsinewassimmeddebType;
use App\Repository\UsinewassimmeddebRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class UsinewassimmeddebController extends AbstractController
{
    #[Route('/', name: 'app_homepage')]
    public function home(): Response
    {
        return $this->redirectToRoute('app_usine_list');
    }

    #[Route('/usine', name: 'app_usine_index')]
    public function index(): Response
    {
        return $this->render('usinewassimmeddeb/index.html.twig', [
            'controller_name' => 'UsinewassimmeddebController',
        ]);
    }

    #[Route('/usine/list', name: 'app_usine_list')]
    public function list(UsinewassimmeddebRepository $repo): Response
    {
        $usines = $repo->findAll();
        return $this->render('usinewassimmeddeb/index.html.twig', [
            'usines' => $usines,
        ]);
    }

    #[Route('/usine/details/{id}', name: 'app_usine_details')]
    public function details($id, UsinewassimmeddebRepository $repo): Response
    {
        $usine = $repo->find($id);
        return $this->render('usinewassimmeddeb/details.html.twig', [
            'title' => 'Usine Details',
            'usine' => $usine,
        ]);
    }

    #[Route('/usine/create', name: 'app_usine_create')]
    #[Route('/usine/new', name: 'app_usine_new')]
    public function create(Request $request, EntityManagerInterface $em): Response
    {
        $usine = new Usinewassimmeddeb();
        $form = $this->createForm(UsinewassimmeddebType::class, $usine);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($usine);
            $em->flush();
            return $this->redirectToRoute('app_usine_list');
        }

        return $this->render('usinewassimmeddeb/form.html.twig', [
            'title' => 'Create Usine',
            'form' => $form,
        ]);
    }

    #[Route('/usine/update/{id}', name: 'app_usine_update')]
    public function update($id, Request $request, EntityManagerInterface $em, UsinewassimmeddebRepository $repo): Response
    {
        $usine = $repo->find($id);
        $form = $this->createForm(UsinewassimmeddebType::class, $usine);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            return $this->redirectToRoute('app_usine_list');
        }

        return $this->render('usinewassimmeddeb/form.html.twig', [
            'title' => 'Update Usine',
            'form' => $form,
        ]);
    }

    #[Route('/usine/delete/{id}', name: 'app_usine_delete')]
    public function delete($id, EntityManagerInterface $em, UsinewassimmeddebRepository $repo): Response
    {
        $usine = $repo->find($id);
        if ($usine) {
            $em->remove($usine);
            $em->flush();
        }
        return $this->redirectToRoute('app_usine_list');
    }
}


