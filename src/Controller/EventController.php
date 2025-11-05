<?php

namespace App\Controller;

use App\Entity\Event;
use App\Form\EventType;
use App\Form\SearchCategoryType;
use App\Form\SearchEventType;
use App\Repository\EventRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
#[Route('/event')]
final class EventController extends AbstractController
{
    #[Route('/', name: 'app_event')]
    public function events(EventRepository $er): Response
    {
        $events = $er->findAll();
        return $this->render('event/list.html.twig', [
            'events' => $events,
        ]);
    }
    #[Route('/new', name: 'app_event_new')]
    public function new(Request $r, EntityManagerInterface $em): Response
    {
        $event=new Event();
        $form = $this->createForm(EventType::class, $event);
        $form->handleRequest($r);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($event);
            $em->flush();
            return $this->redirectToRoute('app_event_new');
        }
        return $this->render('event/new.html.twig', ['form'=>$form->createView()]);
    }
    #[Route('/{id}', name: 'app_event_delete')]
    public function delete($id,EventRepository $er, EntityManagerInterface $em): Response
    {
        $event = $er->find($id);
        $em->remove($event);
        $em->flush();
        return $this->redirectToRoute('app_event');
    }
    #[Route('/edit/{id}', name: 'app_event_edit')]
    public function edit($id, Request $request, EntityManagerInterface $em, EventRepository $er): Response
    {
        $event = $er->find($id);
        $form = $this->createForm(EventType::class, $event);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($event);
            return $this->redirectToRoute('app_event_edit');
        }
        return $this->render('event/edit.html.twig', ['form'=>$form->createView()]);
    }
    #[Route('/events/search', name: 'app_event_search')]
    public function search(Request $request, EventRepository $er): Response
    {
        $form = $this->createForm(SearchEventType::class);
        $form->handleRequest($request);
        $events = [];
        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $events=$er->searchByName($data['name']);
        }
        return $this->render('event/search.html.twig', [
            'form' => $form->createView(),
            'events' => $events,
        ]);
    }
    #[Route('/events/search/category', name: 'app_event_search_by_category')]
    public function searchByCategory(Request $request, EventRepository $eventRepository): Response
    {
        $form = $this->createForm(SearchCategoryType::class);
        $form->handleRequest($request);

        $events = [];

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $nameCategory = $data['category'] ?? '';
            $events = $eventRepository->searchByCategory($nameCategory);
        }

        return $this->render('event/searchByCategory.html.twig', [
            'form' => $form->createView(),
            'events' => $events,
            'isSubmitted' => $form->isSubmitted(),
        ]);
    }
}
