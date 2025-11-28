<?php

namespace App\Controller;

use App\Entity\Author;
use App\Form\AuthorsType;
use App\Repository\AuthorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AuthorController extends AbstractController
{
    private $authors;
    public function __construct(){
        $this->authors = array(
            array('id' => 1, 'picture' => 'images/esprit.png','username' => 'Victor Hugo', 'email' => 'victor.hugo@gmail.com ', 'nb_books' => 100),
            array('id' => 2, 'picture' => 'images/esprit.png','username' => ' William Shakespeare', 'email' =>  ' william.shakespeare@gmail.com', 'nb_books' => 200 ),
            array('id' => 3, 'picture' => 'images/esprit.png','username' => 'Taha Hussein', 'email' => 'taha.hussein@gmail.com', 'nb_books' => 300),
            );
    }
    #[Route('/author', name: 'app_author')]
    public function index(): Response
    {
        return $this->render('author/index.html.twig', [
            'controller_name' => 'AuthorController',
        ]);
    }
    #[Route('/hello')]
    function Hello(){
        return new Response("Bonjour <b>4SE1</b>");
    }
    #[Route('/helloD/{classe}')]
    function HelloD($classe){
        return new Response("Bonjour <b>".$classe."</b>");
    }
    #[Route('/helloDView/{classe}')]
    function HelloDView($classe){
        return $this->render('author/hello.html.twig',['cc'=>$classe]);
    }
    #[Route('/ListeAuthor',name:"Liste")]
    function listAuthor(){
         $authors = array(
            array('id' => 1, 'picture' => 'images/esprit.png','username' => 'Victor Hugo', 'email' => 'victor.hugo@gmail.com ', 'nb_books' => 100),
            array('id' => 2, 'picture' => 'images/esprit.png','username' => ' William Shakespeare', 'email' =>  ' william.shakespeare@gmail.com', 'nb_books' => 200 ),
            array('id' => 3, 'picture' => 'images/esprit.png','username' => 'Taha Hussein', 'email' => 'taha.hussein@gmail.com', 'nb_books' => 300),
            );
            return $this->render('author/liste.html.twig',
        ['auth'=>$authors]);

    }
    function searchById($id){
        foreach($this->authors as $author){
            if($author['id']==$id){
                return $author;
            }
        }
        return null;
    }
    #[Route('/Details/{id}',name:"Det")]
    function DetailAuthor($id){
        $author=$this->searchById($id);
             return $this->render('author/Details.html.twig',
        ['author_name'=>$author['username'],
        'author_book'=>$author['nb_books']]);
    }
    #[Route('/Affiche', name:"Aff")]
    function Affiche(AuthorRepository $repo){
        // $authors=$repo->findAll();
        return $this->render('author/Affiche.html.twig',['auth'=>$repo->findAll()]);
    }
    #[Route('/Details/{ii}',name:"Det")]
    function Details(AuthorRepository $repo,$ii){
        $author=$repo->find($ii);
        return $this->render('author/Detail.html.twig',['a'=>$author]);
    }
    #[Route('/Delete/{ii}',name:"Del")]
    function Delete(AuthorRepository $repo,$ii,EntityManagerInterface $em){
        #Récupération de l'onj à supprimer
        $author=$repo->find($ii);
        #Execiuter la supp
        $em->remove($author);
        $em->flush();
        #redirection vers affiche
        // return $this->redirect('Aff');
        return $this->redirectToRoute('Aff');
    }
    #[Route('/Ajout',name:"Add")]
    function Ajout(Request $request,EntityManagerInterface $em){
        //form
        //2
        $author=new Author();
        // #[2]
        $form=$this->createForm(AuthorsType::class,$author)
        ->add('Ajout',SubmitType::class);
        //3
        $form->handleRequest($request);
        //4
        if ($form->isSubmitted() && $form->isValid()) { 
            //Persist ==>requete Insert into 
            //5
            $em->persist($author);
            //6
            $em->flush();
            //7
            return $this->redirectToRoute('Aff');
        }
        //1
        return $this->render('author/Ajout.html.twig',['ff'=>$form]);
    }
    #[Route('/Update/{ii}',name:"Up")]
    function Update($ii,Request $request,EntityManagerInterface $em,AuthorRepository $repo){
        $author=$repo->find($ii);
        $form=$this->createForm(AuthorsType::class,$author)
        ->add('Update',SubmitType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) { 
            //$em->persist($author);//
            $em->flush();
            return $this->redirectToRoute('Aff');
        }
        return $this->render('author/Ajout.html.twig',['ff'=>$form]);
    }
    #[Route('/Author/Ordred')]
    function AfficheByEmail(AuthorRepository $repo){
        $authors=$repo->OrderByEmail();
         return $this->render('author/Affiche.html.twig',
         ['auth'=>$authors]);
    }
}
