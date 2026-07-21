<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\NewsController;
use App\Repository\NewsRepository;
use App\Entity\News;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\RouterInterface;

class TestNews extends TestCase
{
    private $newsController;
    private $newsRepository;
    private $entityManager;
    private $router;

    protected function setUp(): void
    {
        $this->newsRepository = $this->createMock(NewsRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->router = $this->createMock(RouterInterface::class);

        $this->newsController = new NewsController($this->newsRepository, $this->entityManager, $this->router);
    }

    public function testGetNews(): void
    {
        $news = new News();
        $news->setId(1);
        $news->setTitle('Title');
        $news->setContent('Content');

        $this->newsRepository->expects($this->once())
            ->method('findAll')
            ->willReturn([$news]);

        $response = $this->newsController->getNews();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertJson($response->getContent());
    }

    public function testGetNewsById(): void
    {
        $news = new News();
        $news->setId(1);
        $news->setTitle('Title');
        $news->setContent('Content');

        $this->newsRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($news);

        $response = $this->newsController->getNewsById(1);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertJson($response->getContent());
    }

    public function testGetNewsByIdNotFound(): void
    {
        $this->newsRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->expectException(NotFoundHttpException::class);

        $this->newsController->getNewsById(1);
    }

    public function testCreateNews(): void
    {
        $news = new News();
        $news->setTitle('Title');
        $news->setContent('Content');

        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($news);

        $this->entityManager->expects($this->once())
            ->method('flush');

        $response = $this->newsController->createNews($news);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertJson($response->getContent());
    }

    public function testUpdateNews(): void
    {
        $news = new News();
        $news->setId(1);
        $news->setTitle('Title');
        $news->setContent('Content');

        $this->newsRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($news);

        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($news);

        $this->entityManager->expects($this->once())
            ->method('flush');

        $response = $this->newsController->updateNews(1, $news);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertJson($response->getContent());
    }

    public function testUpdateNewsNotFound(): void
    {
        $news = new News();
        $news->setId(1);
        $news->setTitle('Title');
        $news->setContent('Content');

        $this->newsRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->expectException(NotFoundHttpException::class);

        $this->newsController->updateNews(1, $news);
    }

    public function testDeleteNews(): void
    {
        $news = new News();
        $news->setId(1);
        $news->setTitle('Title');
        $news->setContent('Content');

        $this->newsRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($news);

        $this->entityManager->expects($this->once())
            ->method('remove')
            ->with($news);

        $this->entityManager->expects($this->once())
            ->method('flush');

        $response = $this->newsController->deleteNews(1);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteNewsNotFound(): void
    {
        $news = new News();
        $news->setId(1);
        $news->setTitle('Title');
        $news->setContent('Content');

        $this->newsRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->expectException(NotFoundHttpException::class);

        $this->newsController->deleteNews(1);
    }
}