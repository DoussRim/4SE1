<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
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
    
}
