import NoteCard from './noteCard.vue';
import ChecklistCard from './checklistCard.vue';
import ColorCard from './colorCard.vue';
import LinkCard from './linkCard.vue';

export const nodeRegistry = {
	2: {
	 	component: NoteCard,
		resizable: true,
		resizeMode: 'free',
		minWidth: 200,
		baseWidth: 330,
		maxWidth: 500,
		minHeight: 64,
		baseHeight: 'auto',
		maxHeight: 700,
		rotatable: false,
		dropdown: (card, engine) => [
			{
				type: 'button',
				title: '<i class="fa-solid fa-toggle-off"></i>Reset Size',
				action: () => engine.resetSize(card)
			},
			{
				type: 'list',
				title: 'Select Color',
				action: (value) => engine.update(card, 'color', value),
				parameter: 'color',
				choices : BC.list
			}
		]
	},
	3: {
	 	component: ChecklistCard,
		resizable: true,
		resizeMode: 'free',
		minWidth: 200,
		baseWidth: 330,
		maxWidth: 500,
		minHeight: 64,
		baseHeight: 'auto',
		maxHeight: 700,
		rotatable: false,
		dropdown: (card, engine) => [
			{
				type: 'button',
				title: '<i class="fa-solid fa-toggle-off"></i>Reset Size',
				action: () => engine.resetSize(card)
			},
			{
				type: 'button',
				title: '<i class="fa-solid fa-plus"></i>Nuevo elemento',
				action: () => engine.checklist.addRow(card)
			}
		]
	},
	4: {
	 	component: ColorCard,
		dropdown: false,
		resizable: false,
		resizeMode: 'free',
		minWidth: 200,
		baseWidth: 180,
		maxWidth: 500,
		minHeight: 64,
		baseHeight: 'auto',
		maxHeight: 700,
		rotatable: false,
	},
	5: (card) => {
		const base = {
			component: LinkCard,
			dropdown: true,
			resizable: false,
			rotatable: false,
			dropdown: (card, engine) => [
				{
					type: 'button',
					title: '<i class="fa-solid fa-toggle-off"></i>Toggle Image',
					action: () => engine.toggle(card, 'showImage'),
				},
				{
					type: 'button',
					title: '<i class="fa-solid fa-toggle-off"></i>Toggle Description',
					action: () => engine.toggle(card, 'showDescription'),
				},
				{
					type: 'button',
					title: '<i class="fa-solid fa-toggle-off"></i>Reset Size',
					action: () => engine.resetSize(card)
				},
				{
					type: 'list',
					title: 'Select Color',
					action: 'update',
					parameter: 'color',
					choices : BC.links
				}
			]
		}

		// Emtpy case
		if (card.link_type === 0 && card.url === '') {
			return {
				...base,
				resizeMode: 'free',
				minWidth: 200,
				baseWidth: 410,
				maxWidth: 500,
				minHeight: 64,
				baseHeight: 'auto',
				maxHeight: 700
			}
		}

		// Youtube
		if (card.link_type === 1) {
			return {
				...base,
				resizeMode: 'ratio',
				ratio: (16/9),
				minWidth: 200,
				baseWidth: 410,
				maxWidth: 500,
				minHeight: 64,
				baseHeight: 'auto',
				maxHeight: 700
			}
		}

		// General
		return {
			...base,
			resizeMode: 'free',
			minWidth: 200,
			baseWidth: 410,
			maxWidth: 500,
			minHeight: 64,
			baseHeight: 'auto',
			maxHeight: 700
		}

	}
}
