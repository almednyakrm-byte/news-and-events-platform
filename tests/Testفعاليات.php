<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\ActivitesController;
use App\Repository\ActivitesRepository;
use App\Entity\Activites;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use PHPUnit\Framework\MockObject\MockBuilder;

class TestActivites extends TestCase
{
    private $controller;
    private $repository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock('PDO');
        $this->repository = $this->createMock(ActivitesRepository::class);
        $this->controller = new ActivitesController($this->repository);
    }

    public function testGetAllActivites()
    {
        $activites = [
            new Activites('Activite 1'),
            new Activites('Activite 2'),
        ];

        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($activites);

        $response = $this->controller->getActivites();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($activites), $response->getContent());
    }

    public function testGetActiviteById()
    {
        $activite = new Activites('Activite 1');

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($activite);

        $response = $this->controller->getActivite(1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($activite), $response->getContent());
    }

    public function testGetActiviteByIdNotFound()
    {
        $this->expectException(NotFoundHttpException::class);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->controller->getActivite(1);
    }

    public function testCreateActivite()
    {
        $activite = new Activites('Activite 1');

        $this->repository->expects($this->once())
            ->method('create')
            ->with($activite)
            ->willReturn($activite);

        $request = new Request([], [], ['activite' => 'Activite 1']);
        $response = $this->controller->postActivite($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals(json_encode($activite), $response->getContent());
    }

    public function testCreateActiviteBadRequest()
    {
        $this->expectException(BadRequestHttpException::class);

        $request = new Request([], [], ['activite' => '']);
        $this->controller->postActivite($request);
    }

    public function testUpdateActivite()
    {
        $activite = new Activites('Activite 1');

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($activite);

        $this->repository->expects($this->once())
            ->method('update')
            ->with($activite)
            ->willReturn($activite);

        $request = new Request([], [], ['activite' => 'Activite 2']);
        $response = $this->controller->putActivite(1, $request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($activite), $response->getContent());
    }

    public function testUpdateActiviteNotFound()
    {
        $this->expectException(NotFoundHttpException::class);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->controller->putActivite(1, new Request());
    }

    public function testDeleteActivite()
    {
        $activite = new Activites('Activite 1');

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($activite);

        $this->repository->expects($this->once())
            ->method('delete')
            ->with($activite);

        $response = $this->controller->deleteActivite(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteActiviteNotFound()
    {
        $this->expectException(NotFoundHttpException::class);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->controller->deleteActivite(1);
    }
}


This test file covers the following scenarios:

- `testGetAllActivites`: Tests the `getActivites` method to ensure it returns a list of all activites.
- `testGetActiviteById`: Tests the `getActivite` method to ensure it returns a single activite by ID.
- `testGetActiviteByIdNotFound`: Tests the `getActivite` method to ensure it throws a `NotFoundHttpException` when the activite is not found.
- `testCreateActivite`: Tests the `postActivite` method to ensure it creates a new activite.
- `testCreateActiviteBadRequest`: Tests the `postActivite` method to ensure it throws a `BadRequestHttpException` when the request is invalid.
- `testUpdateActivite`: Tests the `putActivite` method to ensure it updates an existing activite.
- `testUpdateActiviteNotFound`: Tests the `putActivite` method to ensure it throws a `NotFoundHttpException` when the activite is not found.
- `testDeleteActivite`: Tests the `deleteActivite` method to ensure it deletes an existing activite.
- `testDeleteActiviteNotFound`: Tests the `deleteActivite` method to ensure it throws a `NotFoundHttpException` when the activite is not found.