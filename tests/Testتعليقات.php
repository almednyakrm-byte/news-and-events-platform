<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\CommentsController;
use App\Repository\CommentsRepository;
use App\Entity\Comments;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;
use PHPUnit\Framework\MockObject\MockObject;

class TestCommentsController extends TestCase
{
    private $commentsController;
    private $commentsRepository;
    private $entityManager;
    private $router;
    private $request;

    protected function setUp(): void
    {
        $this->commentsRepository = $this->createMock(CommentsRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->request = $this->createMock(Request::class);

        $this->commentsController = new CommentsController(
            $this->commentsRepository,
            $this->entityManager,
            $this->router
        );
    }

    public function testGetComments(): void
    {
        $comments = [
            new Comments(),
            new Comments(),
        ];

        $this->commentsRepository->expects($this->once())
            ->method('findAll')
            ->willReturn($comments);

        $response = $this->commentsController->getComments($this->request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testPostComments(): void
    {
        $comment = new Comments();
        $comment->setId(1);

        $this->commentsRepository->expects($this->once())
            ->method('save')
            ->with($comment)
            ->willReturn($comment);

        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willReturn(null);

        $response = $this->commentsController->postComments($this->request);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testPutComments(): void
    {
        $comment = new Comments();
        $comment->setId(1);

        $this->commentsRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($comment);

        $this->commentsRepository->expects($this->once())
            ->method('save')
            ->with($comment)
            ->willReturn($comment);

        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willReturn(null);

        $response = $this->commentsController->putComments($this->request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteComments(): void
    {
        $comment = new Comments();
        $comment->setId(1);

        $this->commentsRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($comment);

        $this->commentsRepository->expects($this->once())
            ->method('remove')
            ->with($comment)
            ->willReturn($comment);

        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willReturn(null);

        $response = $this->commentsController->deleteComments($this->request);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}