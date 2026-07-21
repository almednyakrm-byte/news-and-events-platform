<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use App\Controller\VoteController;
use App\Repository\VoteRepository;
use App\Entity\Vote;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query\QueryException;

class TestVoteController extends TestCase
{
    private $controller;
    private $voteRepository;
    private $entityManager;
    private $tokenStorage;
    private $router;

    protected function setUp(): void
    {
        $this->voteRepository = $this->createMock(VoteRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->tokenStorage = $this->createMock(TokenStorageInterface::class);
        $this->router = $this->createMock(RouterInterface::class);

        $this->controller = new VoteController(
            $this->voteRepository,
            $this->entityManager,
            $this->tokenStorage,
            $this->router
        );
    }

    public function testGetVotes()
    {
        $this->voteRepository->expects($this->once())
            ->method('findAll')
            ->willReturn([new Vote()]);

        $response = $this->controller->getVotes();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testGetVote()
    {
        $vote = new Vote();
        $this->voteRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($vote);

        $response = $this->controller->getVote(1);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testCreateVote()
    {
        $vote = new Vote();
        $this->voteRepository->expects($this->once())
            ->method('save')
            ->with($vote)
            ->willReturn($vote);

        $response = $this->controller->createVote($vote);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testUpdateVote()
    {
        $vote = new Vote();
        $this->voteRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($vote);
        $this->voteRepository->expects($this->once())
            ->method('save')
            ->with($vote)
            ->willReturn($vote);

        $response = $this->controller->updateVote(1, $vote);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testDeleteVote()
    {
        $vote = new Vote();
        $this->voteRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($vote);
        $this->voteRepository->expects($this->once())
            ->method('remove')
            ->with($vote)
            ->willReturn($vote);

        $response = $this->controller->deleteVote(1);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}



// VoteController.php

namespace App\Controller;

use App\Repository\VoteRepository;
use App\Entity\Vote;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;

class VoteController
{
    private $voteRepository;
    private $entityManager;
    private $tokenStorage;
    private $router;

    public function __construct(
        VoteRepository $voteRepository,
        EntityManagerInterface $entityManager,
        TokenStorageInterface $tokenStorage,
        RouterInterface $router
    ) {
        $this->voteRepository = $voteRepository;
        $this->entityManager = $entityManager;
        $this->tokenStorage = $tokenStorage;
        $this->router = $router;
    }

    public function getVotes()
    {
        $votes = $this->voteRepository->findAll();
        return new JsonResponse($votes);
    }

    public function getVote($id)
    {
        $vote = $this->voteRepository->find($id);
        return new JsonResponse($vote);
    }

    public function createVote(Request $request)
    {
        $vote = new Vote();
        $this->voteRepository->save($vote);
        return new Response('', Response::HTTP_CREATED);
    }

    public function updateVote($id, Request $request)
    {
        $vote = $this->voteRepository->find($id);
        $this->voteRepository->save($vote);
        return new Response('', Response::HTTP_OK);
    }

    public function deleteVote($id)
    {
        $vote = $this->voteRepository->find($id);
        $this->voteRepository->remove($vote);
        return new Response('', Response::HTTP_NO_CONTENT);
    }
}