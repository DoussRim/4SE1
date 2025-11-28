<?php

namespace App\Repository;

use App\Entity\Book;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Query\Parameter;
/**
 * @extends ServiceEntityRepository<Book>
 */
class BookRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Book::class);
    }

//    /**
//     * @return Book[] Returns an array of Book objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('b')
//            ->andWhere('b.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('b.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Book
//    {
//        return $this->createQueryBuilder('b')
//            ->andWhere('b.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
function SearchTitle($tt){
    // $req=$this->createQueryBuilder('b')
    // ->where('b.title LIKE ?1')
    // ->setParameter('1','%'.$tt.'%')
    // ->getQuery()->getResult();
    // return $req;
    return $this->createQueryBuilder('b')

    ->where('b.title LIKE ?1')
    ->orderBy('b.publicationDate')
    ->setParameter('1','%'.$tt.'%')
    ->getQuery()->getResult();
}
function ShowByDate(){
    $req=$this->createQueryBuilder('b')
    ->join('b.author','a')->addSelect('a')
    ->where('b.publicationDate > :d')
    ->andWhere('a.nbbook > :nb')
    ->setParameter('d','2023-01-01')
     ->setParameter('nb',10);
    // 
    // ->setParameters(
    //     new ArrayCollection([
    //                  new Parameter('d','2023-01-01'),
    //                  new Parameter('nb',10)
    //     //'nb'=>10,'date'=>'2023-01-01'
    //     ]));
        return $req->getQuery()->getResult();
}
function  ByDateDQL(){
    $em=$this->getEntityManager();
    $req=$em->createQuery('
    select b from App\Entity\Book b where
    b.publicationDate BETWEEN ?1 and ?2')
    ->setParameters([1=>'2021-01-01',2=>'2023-01-01']); 
    return $req->getResult();
}
}
