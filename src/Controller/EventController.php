<?php

namespace App\Controller;

use App\Entity\Event;
use App\Repository\EventRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/events')]
class EventController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private ValidatorInterface $validator
    ) {}

    #[Route('/', name: 'event_index')]
    public function index(Request $request, EventRepository $eventRepository): Response
    {
        $type = $request->query->get('type');
        
        if ($type) {
            $events = $eventRepository->findBy(['type' => $type]);
        } else {
            $events = $eventRepository->findAll();
        }
        
        // Get all available event types for the filter
        $types = ['music', 'sport', 'movie', 'theater'];
        
        return $this->render('event/index.html.twig', [
            'events' => $events,
            'types' => $types,
            'currentType' => $type,
        ]);
    }

    #[Route('/{id}', name: 'event_show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(Event $event): Response
    {
        return $this->render('event/show.html.twig', [
            'event' => $event,
        ]);
    }

    #[Route('/new', name: 'event_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        $event = new Event();
        $types = ['music', 'sport', 'movie', 'theater'];
        
        if ($request->isMethod('POST')) {
            $this->handleFormSubmission($request, $event);
            
            $errors = $this->validator->validate($event);
            
            if (count($errors) === 0) {
                $this->entityManager->persist($event);
                $this->entityManager->flush();
                
                $this->addFlash('success', 'Event created successfully!');
                return $this->redirectToRoute('event_show', ['id' => $event->getId()]);
            }
            
            foreach ($errors as $error) {
                $this->addFlash('error', $error->getMessage());
            }
        }
        
        return $this->render('event/new.html.twig', [
            'event' => $event,
            'types' => $types,
        ]);
    }

    #[Route('/{id}/edit', name: 'event_edit', methods: ['GET', 'POST'], requirements: ['id' => '\d+'])]
    public function edit(Request $request, Event $event): Response
    {
        $types = ['music', 'sport', 'movie', 'theater'];
        
        if ($request->isMethod('POST')) {
            $this->handleFormSubmission($request, $event);
            
            $errors = $this->validator->validate($event);
            
            if (count($errors) === 0) {
                $this->entityManager->flush();
                
                $this->addFlash('success', 'Event updated successfully!');
                return $this->redirectToRoute('event_show', ['id' => $event->getId()]);
            }
            
            foreach ($errors as $error) {
                $this->addFlash('error', $error->getMessage());
            }
        }
        
        return $this->render('event/edit.html.twig', [
            'event' => $event,
            'types' => $types,
        ]);
    }

    #[Route('/{id}', name: 'event_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function delete(Request $request, Event $event): Response
    {
        if ($this->isCsrfTokenValid('delete'.$event->getId(), $request->request->get('_token'))) {
            $this->entityManager->remove($event);
            $this->entityManager->flush();
            
            $this->addFlash('success', 'Event deleted successfully!');
        }
        
        return $this->redirectToRoute('event_index');
    }

    private function handleFormSubmission(Request $request, Event $event): void
    {
        $event->setName($request->request->get('name', ''));
        $event->setDescription($request->request->get('description', ''));
        $event->setImageUrl($request->request->get('imageUrl') ?: null);
        $event->setCapacity((int) $request->request->get('capacity', 0));
        $event->setContactEmail($request->request->get('contactEmail', ''));
        $event->setContactPhone($request->request->get('contactPhone') ?: null);
        $event->setAddressStreet($request->request->get('addressStreet', ''));
        $event->setAddressZip($request->request->get('addressZip', ''));
        $event->setAddressCity($request->request->get('addressCity', ''));
        $event->setUrl($request->request->get('url') ?: null);
        $event->setType($request->request->get('type', ''));
        
        // Handle date
        $dateString = $request->request->get('date');
        if ($dateString) {
            try {
                $event->setDate(new \DateTime($dateString));
            } catch (\Exception $e) {
                // Handle invalid date
            }
        }
        
        // Handle start time
        $timeString = $request->request->get('startTime');
        if ($timeString) {
            try {
                $event->setStartTime(new \DateTime($timeString));
            } catch (\Exception $e) {
                // Handle invalid time
            }
        }
    }
}