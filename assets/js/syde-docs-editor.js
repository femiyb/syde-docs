/* global wp */
(function(){
	if(!window.wp || !wp.blocks || !wp.domReady) return;
	wp.domReady(function(){
		try{
			wp.blocks.registerBlockVariation('core/query', {
				name: 'syde-docs-index',
				title: 'Docs Index (Syde)',
				description: 'Preconfigured list of Syde Docs with optional section filter.',
				attributes: {
					query: { perPage: 20, postType: 'syde_doc', order: 'asc', orderBy: 'title' },
					displayLayout: { type: 'list' }
				},
				innerBlocks: [
					['core/post-template', {}, [
						['core/group', { className: 'syde-docs-list' }, [
							['core/heading', { level: 3 }, [[ 'core/post-title', { isLink: true } ]]],
							['core/post-excerpt', { moreText: 'Read' }]
						]]
					]],
					['core/query-no-results', {}, [['core/paragraph', { content: 'No docs found.' }]]],
				],
				icon: 'media-document',
				isActive: (attrs) => attrs?.query?.postType === 'syde_doc'
			});
		} catch(e) {}
	});
})();