<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Movie;

class MovieFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $movie = new Movie();
        $movie->setTitle('The Dark Knight');
        $movie->setReleaseYear(2008);
        $movie->setDescription('This Is The Desciption Of The Dark Knight');
        $movie->setImagePath('https://cdn.pixabay.com/photo/2017/09/19/23/13/batman-2767003_1280.jpg');

        // add Data to Pivote Table
        $movie->addActor($this->getReference('actor_1'));
        $movie->addActor($this->getReference('actor_2'));
        $manager->persist($movie);
        
        $movie2 = new Movie();
        $movie2->setTitle('Avengers : EndGame');
        $movie2->setReleaseYear(2008);
        $movie2->setDescription('This Is The Desciption Of Avengers : EndGame');
        $movie2->setImagePath('https://cdn.pixabay.com/photo/2019/12/15/23/29/hulk-4698161_1280.jpg');
        $movie2->addActor($this->getReference('actor_3'));
        $movie2->addActor($this->getReference('actor_4'));
        $manager->persist($movie2);

        $manager->flush();
    }
}
