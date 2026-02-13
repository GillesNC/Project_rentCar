<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\UserFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admintest')]
final class AdminController extends AbstractController
{
//    #[Route('/{id}', name: 'admin', methods: ['GET'])]
//    public function index(User $user): Response
//    {
//        return $this->render('admin/index.html.twig', [
//            'user' => $user,
//        ]);
//    }
//
//    #[Route('/edit/{id}', name: 'admin_edit', methods: ['GET', 'POST'])]
//    public function edit(Request $request, User $user, EntityManagerInterface $entityManager, UserPasswordHasherInterface $userPasswordHasher): Response
//    {
//        $form = $this->createForm(UserFormType::class, $user);
//        $form->handleRequest($request);
//
//        if ($form->isSubmitted() && $form->isValid()) {
//            /** @var string $plainPassword */
//            $plainPassword = $form->get('plainPassword')->getData();
//            $user->setPassword($userPasswordHasher->hashPassword($user, $plainPassword));
//            $entityManager->flush();
//            return $this->redirectToRoute('admin', [], Response::HTTP_SEE_OTHER);
//        }
//
//        return $this->render('admin/edit.html.twig', [
//            'user' => $user,
//            'form' => $form,
//        ]);
//    }
}
