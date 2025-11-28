<?php

namespace App\Controller;
use App\Form\BookType;
use App\Entity\Book;
use App\Repository\BookRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
#[Route('/book')]
final class BookController extends AbstractController
{
    #[Route('/book', name: 'app_book')]
    public function index(): Response
    {
        return $this->render('book/index.html.twig', [
            'controller_name' => 'BookController',
        ]);
    }
    #[Route('/Ajout')]
    function Ajout(Request $request, EntityManagerInterface $em){
        $book=new Book();
        $form=$this->createForm(BookType::class,$book)
        ->add('Ajout',SubmitType::class);
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid()){
            $book->setPublished(True);
            $nb=$book->getAuthor()->getNbbook()+1;
            $book->getAuthor()->setNbbook($nb);
            $em->persist($book);
            $em->flush();
            $this->redirectToRoute("Aff");
        }
        return $this->render('book/Ajout.html.twig',['ff'=>$form]);

    }
    #[Route('/Affiche',name:"Aff")]
    function Affich(BookRepository $repo){
        return $this->render('book/Affiche.html.twig',
    ["bb"=>$repo->findAll()]);

    }
    #[Route('/search',name:"ss")]
    function search(Request $request,BookRepository $repo){
        $search=$request->get('search');
        $book=$repo->findByTitle($search);
        return $this->render('book/Affiche.html.twig',
        ['bb'=>$book]);

    }
    #[Route('/Title',name:"ss")]
     function SearachByTitle(Request $req,BookRepository $repo){
          $search=$req->get('search');
        $book=$repo->SearchTitle($search);
        return $this->render('book/Affiche.html.twig',
        ['bb'=>$book]);
     }
     #[Route('/searchByDate')]
    function searchByDate(BookRepository $repo){
        
        $book=$repo->ShowByDate();
        return $this->render('book/Affiche.html.twig',
        ['bb'=>$book]);
    }
    #[Route('/ByDate',name:"ss")]
    function ByDate(BookRepository $repo){
        
        $book=$repo->ByDateDQL();
        return $this->render('book/Affiche.html.twig',
        ['bb'=>$book]);
    }
}
