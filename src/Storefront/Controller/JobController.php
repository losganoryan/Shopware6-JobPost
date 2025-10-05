<?php
declare(strict_types=1);

namespace JobPost\Storefront\Controller;


use Shopware\Storefront\Controller\StorefrontController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Shopware\Core\System\SystemConfig\SystemConfigService;

use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepositoryInterface;

use Shopware\Core\System\SalesChannel\SalesChannelContext;
use Shopware\Storefront\Page\GenericPageLoaderInterface;

use Shopware\Core\Framework\Context;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;

use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\EqualsFilter;

#[Route(defaults: ['_routeScope' => ['storefront']])]
class JobController extends StorefrontController
{
    private GenericPageLoaderInterface $genericPageLoader;
    private SystemConfigService $systemConfigService;
    private EntityRepository $mediaRepository;
    // private SalesChannelContext $salesChannelContext;

    public function __construct(GenericPageLoaderInterface $genericPageLoader, SystemConfigService $systemConfigService, EntityRepository $mediaRepository)
    {
        $this->genericPageLoader = $genericPageLoader;
        $this->systemConfigService = $systemConfigService;
        $this->mediaRepository = $mediaRepository;
        // $this->salesChannelContext = $salesChannelContext;
    }

    #[Route(path: '/job', name: 'frontend.jobs', methods: ['GET'])]
    public function showJobs(Request $request, SalesChannelContext $salesChannelContext, Context $context): Response
    {
        $page = $this->genericPageLoader->load($request, $salesChannelContext);
        // dd($page);
        $jobPageHeading = $this->systemConfigService->get('JobPost.config.jobPageHeading');
        $imageId = $this->systemConfigService->get('JobPost.config.jobPageImage');
        $medias = $this->mediaRepository->search(new Criteria([$imageId]), $context)->first();

        return $this->renderStorefront('@JobPost/storefront/page/jobs.html.twig', [
            'heading' => $jobPageHeading,
            'page' => $page,
            'imagePath' => $medias->getUrl()
        ]);
    }
}