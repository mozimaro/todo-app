<?php

namespace App\Repository;

use App\Entity\TodoList;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<TodoList>
 */
class TodoListRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TodoList::class);
    }

    public function addTodo(string $title): TodoList
    {
        $todo = new TodoList();
        $todo->setTitle($title);
        $todo->setDone(false);

        $em = $this->getEntityManager();
        $em->persist($todo);
        $em->flush();

        return $todo;
    }

    /**
     *   Get Todos
     *
     * @return TodoList[]
     */
    public function getTodos(): array
    {
        return $this->findAll(); // findAll() موجودة تلقائياً في ServiceEntityRepository
    }



    /**
     *   Update Todo title by id
     *
     * @param int $id
     * @param string $newTitle
     * @return TodoList|null
     */
    public function updateTodoTitleById(int $id, string $newTitle): ?TodoList
    {
        $todo = $this->find($id);

        if (!$todo) {
            return null; // إذا ما لقاهاش
        }

        $todo->setTitle($newTitle);

        $em = $this->getEntityManager();
        $em->flush();

        return $todo;
    }


    /**
    * Delete todo by id
    */
    public function deleteTodoById(int $id): bool
    {
        $todo = $this->find($id);

        if (!$todo) {
            return false;
        }

        $em = $this->getEntityManager();
        $em->remove($todo);
        $em->flush();

        return true;
    }
}
