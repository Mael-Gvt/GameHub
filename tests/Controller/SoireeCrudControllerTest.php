<?php

namespace App\Tests\Controller;

use App\Entity\Jeu;
use App\Entity\Soiree;
use App\Entity\Utilisateur;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class SoireeCrudControllerTest extends WebTestCase
{
    private function creerAdmin(EntityManagerInterface $em): Utilisateur
    {
        $admin = new Utilisateur();
        $admin->setNom('Martin');
        $admin->setPrenom('Alice');
        $admin->setEmail('admin-' . bin2hex(random_bytes(8)) . '@mail.com');
        $admin->setMdp('Azerty123!');
        $admin->setRoles(['ROLE_ADMIN', 'ROLE_USER']);

        $em->persist($admin);
        $em->flush();

        return $admin;
    }

    private function creerUtilisateur(EntityManagerInterface $em): Utilisateur
    {
        $utilisateur = new Utilisateur();
        $utilisateur->setNom('John');
        $utilisateur->setPrenom('Smith');
        $utilisateur->setEmail('utilisateur-' . bin2hex(random_bytes(8)) . '@mail.com');
        $utilisateur->setMdp('Azerty123!');
        $utilisateur->setRoles(['ROLE_USER']);

        $em->persist($utilisateur);
        $em->flush();

        return $utilisateur;
    }

    private function creerJeu(EntityManagerInterface $em): Jeu
    {
        $jeu = new Jeu();
        $jeu->setTitre('Catan-' . bin2hex(random_bytes(8)));
        $jeu->setDescription('Jeu de développement et de stratégie.');
        $jeu->setNbJoueurs('3 à 4');
        $jeu->setDureeMoyenne('90 minutes');
        $jeu->setAgeMinimum('10 ans');

        $em->persist($jeu);
        $em->flush();

        return $jeu;
    }

    public function testAdminPeutAccederAuCrud(): void
    {
        $client = static::createClient();
        $em = static::getContainer()->get(EntityManagerInterface::class);

        $admin = $this->creerAdmin($em);
        $client->loginUser($admin);

        $client->request('GET', '/admin');
        $client->followRedirect();

        self::assertResponseIsSuccessful();
    }

    public function testUtilisateurNePeutPasAccederAuCrud(): void
    {
        $client = static::createClient();
        $em = static::getContainer()->get(EntityManagerInterface::class);

        $utilisateur = $this->creerUtilisateur($em);
        $client->loginUser($utilisateur);

        $client->request('GET', '/admin');

        self::assertResponseStatusCodeSame(403);
    }

    public function testCreationSoiree(): void
    {
        $client = static::createClient();
        $em = static::getContainer()->get(EntityManagerInterface::class);

        $admin = $this->creerAdmin($em);
        $client->loginUser($admin);

        $jeu = $this->creerJeu($em);
        $soiree = new Soiree();
        $soiree->setNom('Soirée Catan');
        $soiree->setDateSoiree(new \DateTimeImmutable('2026-12-20'));
        $soiree->setNbMaxParticipants(8);
        $soiree->setJeu($jeu);

        $em->persist($soiree);
        $em->flush();

        $id = $soiree->getId();
        self::assertNotNull($id);

        $em->clear();
        $soireeEnBase = $em->getRepository(Soiree::class)->find($id);

        self::assertNotNull($soireeEnBase);
        self::assertSame('Soirée Catan', $soireeEnBase->getNom());
        self::assertSame(8, $soireeEnBase->getNbMaxParticipants());
        self::assertSame($jeu->getId(), $soireeEnBase->getJeu()?->getId());
    }

    public function testModificationSoiree(): void
    {
        $client = static::createClient();
        $em = static::getContainer()->get(EntityManagerInterface::class);

        $admin = $this->creerAdmin($em);
        $client->loginUser($admin);

        $jeu = $this->creerJeu($em);
        $soiree = new Soiree();
        $soiree->setNom('Soirée Catan');
        $soiree->setDateSoiree(new \DateTimeImmutable('2026-12-20'));
        $soiree->setNbMaxParticipants(8);
        $soiree->setJeu($jeu);

        $em->persist($soiree);
        $em->flush();

        $id = $soiree->getId();
        $soiree->setNom('Soirée Catan avancée');
        $soiree->setNbMaxParticipants(10);
        $em->flush();
        $em->clear();

        $soireeModifiee = $em->getRepository(Soiree::class)->find($id);

        self::assertNotNull($soireeModifiee);
        self::assertSame('Soirée Catan avancée', $soireeModifiee->getNom());
        self::assertSame(10, $soireeModifiee->getNbMaxParticipants());
    }

    public function testSuppressionSoiree(): void
    {
        $client = static::createClient();
        $em = static::getContainer()->get(EntityManagerInterface::class);

        $admin = $this->creerAdmin($em);
        $client->loginUser($admin);

        $jeu = $this->creerJeu($em);
        $soiree = new Soiree();
        $soiree->setNom('Soirée Catan');
        $soiree->setDateSoiree(new \DateTimeImmutable('2026-12-20'));
        $soiree->setNbMaxParticipants(8);
        $soiree->setJeu($jeu);

        $em->persist($soiree);
        $em->flush();

        $id = $soiree->getId();
        self::assertNotNull($id);

        $em->remove($soiree);
        $em->flush();
        $em->clear();

        self::assertNull($em->getRepository(Soiree::class)->find($id));
    }
}