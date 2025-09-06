<?php

namespace App\Controller;

use App\Repository\TodoListRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use App\Dto\TodosSchema;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class TodosController extends AbstractController
{
    private TodoListRepository $todoRepo;

    public function __construct(TodoListRepository $todoRepo)
    {
        $this->todoRepo = $todoRepo;
    }

    #[Route('/todos', name: 'add_todo', methods: ['POST'])]
    public function addTodo(Request $request, ValidatorInterface $validator): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $dto = new TodosSchema();
        $dto->title = $data['title'] ?? null;

        $errors = $validator->validate($dto);

        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[] = $error->getMessage();
            }

            return $this->json([
                'status' => 'fail',
                'message' => $errorMessages[0], // نرجع كان أول غلطة
            ], 400);
        }
        $todo = $this->todoRepo->addTodo($dto->title);

        return $this->json([
            'status' => 'success',
            'message' => 'Create todo success',
            'data' => [
                'todo' => [
                    'title' => $todo->getTitle(),
                    'done' => $todo->isDone(),
                ]
            ]
        ], 201);
    }
    // ------------------ GET Todos ------------------
    #[Route('/todos', name: 'get_todos', methods: ['GET'])]
    public function getTodos(): JsonResponse
    {
        $todos = $this->todoRepo->getTodos();

        // نحول كل TodoList object إلى مصفوفة
        $todosArray = array_map(function ($todo) {
            return [
                'title' => $todo->getTitle(),
                'done' => $todo->isDone(),
            ];
        }, $todos);

        return $this->json([
            'status' => 'success',
            'message' => 'Get Todos success',
            'data' => [
                'todos' => $todosArray
            ]
        ]);
    }




    // ------------------ UPDATE Todo title ------------------
    #[Route('/todos/{id}', name: 'update_todo', methods: ['PUT'])]
    public function updateTodoTitleById(int $id, Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['title']) || empty($data['title'])) {
            return $this->json([
                'status' => 'error',
                'message' => 'Title is required'
            ], 400);
        }

        $todo = $this->todoRepo->updateTodoTitleById($id, $data['title']);

        if (!$todo) {
            return $this->json([
                'status' => 'error',
                'message' => 'Todo not found'
            ], 404);
        }

        return $this->json([
            'status' => 'success',
            'message' => 'Update todo success',
            'data' => [
                'todo' => [
                    'id'    => $todo->getId(),
                    'title' => $todo->getTitle(),
                    'done'  => $todo->isDone(),
                ]
            ]
        ]);
    }



    #[Route('/todos/{id}', name: 'delete_todo', methods: ['DELETE'])]
    public function deleteTodoById(int $id): JsonResponse
    {
        $deleted = $this->todoRepo->deleteTodoById($id);

        if (!$deleted) {
            return $this->json(['error' => 'Todo not found'], 404);
        }

        return $this->json([
            'message' => 'Todo deleted successfully',
            'id' => $id,
        ]);
    }
}
