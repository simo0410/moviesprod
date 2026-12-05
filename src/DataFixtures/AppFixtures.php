<?php

namespace App\DataFixtures;

use App\Entity\Artist;
use App\Entity\Category;
use App\Entity\Director;
use App\Entity\Film;
use App\Entity\Review;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        //Catégories

        $drame = new Category();
        $drame->setNom('Drame');
        $manager->persist($drame);

        $action = new Category();
        $action->setNom('Action');
        $manager->persist($action);

        $romance = new Category();
        $romance->setNom('Romance');
        $manager->persist($romance);

        $comedie = new Category();
        $comedie->setNom('Comédie');
        $manager->persist($comedie);

        $biopic = new Category();
        $biopic->setNom('Biopic');
        $manager->persist($biopic);

        //Artistes
        $tom = new Artist();
        $tom->setFirstName('Tom');
        $tom->setlastName('Cruise');
        $tom->setBirthDate(new \DateTime('1966-09-04'));
        $tom->setGender('M');
        $manager->persist($tom);

        $keanu = new Artist();
        $keanu->setFirstName('keanu');
        $keanu->setlastName('Reeves');
        $keanu->setBirthDate(new \DateTime('1969-10-04'));
        $keanu->setGender('M');
        $manager->persist($keanu);

        $kate = new Artist();
        $kate->setFirstName('Kate');
        $kate->setlastName('Winslet');
        $kate->setBirthDate(new \DateTime('1970-04-04'));
        $kate->setGender('F');
        $manager->persist($kate);

        $leonardo = new Artist();
        $leonardo->setFirstName('Leonardo');
        $leonardo->setlastName('DiCaprio');
        $leonardo->setBirthDate(new \DateTime('1968-02-04'));
        $leonardo->setGender('M');
        $manager->persist($leonardo);

        $danzel = new Artist();
        $danzel->setFirstName('Denzel');
        $danzel->setlastName('Washington');
        $danzel->setBirthDate(new \DateTime('1963-02-04'));
        $danzel->setGender('M');
        $manager->persist($danzel);

        $kevin = new Artist();
        $kevin->setFirstName('Kevin');
        $kevin->setlastName('Costner');
        $kevin->setBirthDate(new \DateTime('1958-02-04'));
        $kevin->setGender('M');
        $manager->persist($kevin);

        $bob = new Artist();
        $bob->setFirstName('Bob');
        $bob->setlastName('Sull');
        $bob->setBirthDate(new \DateTime('1950-06-04'));
        $bob->setGender('M');
        $manager->persist($bob);

        //Directors
        $cameron = new Director();
        $cameron->setFirstname('James');
        $cameron->setlastname('Cameron');
        $cameron->setBirthDate(new \DateTime('1954-08-16'));
        $cameron->setNationality('Canadien');
        $manager->persist($cameron);

        $stone = new Director();
        $stone->setFirstname('Oliver');
        $stone->setlastname('Stone');
        $stone->setBirthDate(new \DateTime('1946-09-15'));
        $stone->setNationality('Americain');
        $manager->persist($stone);

        $nolan = new Director();
        $nolan->setFirstname('Christophe');
        $nolan->setlastname('Nolan');
        $nolan->setBirthDate(new \DateTime('1970-07-30'));
        $nolan->setNationality('Britannique');
        $manager->persist($nolan);



        //Films
        $jfk = new Film();
        $jfk->setTitre('JFK');
        $jfk->setDescription('Enquête autour de l\'assassinat du président américain John Fitzgerald Kennedy');
        $jfk->setCategory($drame);
        $jfk->setDirector($stone);
        $jfk->addArtist($kevin);
        $manager->persist($jfk);

        $malcolmx = new Film();
        $malcolmx->setTitre('Malcolm X');
        /* $malcolmx->setDescription('un film biographique sur Malcolm X'); */
        $malcolmx->setCategory($biopic);
        $malcolmx->setDirector($nolan);
        $malcolmx->addArtist($danzel);
        $manager->persist($malcolmx);

        $titanic = new Film();
        $titanic->setTitre('Titanic');
        $titanic->setDescription('l\'histoire fictive de deux jeunes passagers du paquebot Titanic');
        $titanic->setCategory($romance);
        $titanic->setDirector($cameron);
        $titanic->addArtist($leonardo);
        $titanic->addArtist($kate);
        $manager->persist($titanic);

        $john = new Film();
        $john->setTitre('John Wick');
        $john->setDescription('Tueur à gages repenti');
        $john->setCategory($action);
        $john->addArtist($keanu);
        $manager->persist($john);

        $mission = new Film();
        $mission->setTitre('Mission Impossible');
        $mission->setDescription('Un ancien agent renégat menace de déployer une arme biologique mortelle');
        $mission->setCategory($action);
        $mission->addArtist($tom);
        $manager->persist($mission);

        $test = new Film();
        $test->setTitre('Film Test');
        $test->setDescription('testing film');
        $test->setCategory($action);
        /* $test->addArtist($tom); */
        $manager->persist($test);

        $review1 = new Review();
        $review1->setAuthor('Sull');
        $review1->setContent('Un chef-d\'oeuvre, la fin est incroyable.');
        $review1->setRating(5);
        $review1->setCreatedAt(new \DateTimeImmutable('2026-11-20 18:30'));
        $review1->setFilm($titanic);
        $manager->persist($review1);

        $review2 = new Review();
        $review2->setAuthor('Sarah');
        $review2->setContent('Beau film, mais un peu trop long !');
        $review2->setRating(3);
        $review2->setCreatedAt(new \DateTimeImmutable('2026-11-22 21:30'));
        $review2->setFilm($titanic);
        $manager->persist($review2);

        $review3 = new Review();
        $review3->setAuthor('Lydia');
        $review3->setContent('Un film magnifique !');
        $review3->setRating(5);
        $review3->setCreatedAt(new \DateTimeImmutable('2026-11-25 22:00'));
        $review3->setFilm($titanic);
        $manager->persist($review3);

        $review4 = new Review();
        $review4->setAuthor('Robert');
        $review4->setContent('Super !');
        $review4->setRating(4);
        $review4->setCreatedAt(new \DateTimeImmutable('2026-10-22 23:30'));
        $review4->setFilm($john);
        $manager->persist($review4);



        $manager->flush();
    }
}
