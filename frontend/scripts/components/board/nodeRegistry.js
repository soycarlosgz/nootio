import BoardCard from './boardCard.vue';
import NoteCard from './noteCard.vue';
import ChecklistCard from './checklistCard.vue';
import ColorCard from './colorCard.vue';
import LinkCard from './linkCard.vue';
import ImageCard from './imageCard.vue';
import HeadingCard from './headingCard.vue';

export const nodeRegistry = {
	1: {
		name: 'board',
		component: BoardCard,
		resizable: false,
		resizeMode: 'free',
		minWidth: 120,
		baseWidth: 120,
		maxWidth: 200,
		minHeight: 110,
		baseHeight: 'auto',
		maxHeight: 250,
		rotatable: false,
		dropdown: (card, engine) => [
			{
				type: 'button',
				text: '<i class="fa-solid fa-toggle-off"></i>Reset Size',
				action: () => engine.resetSize(card)
			},
			{
				type: 'spacer'
			},
			{
				type: 'button',
				text: '<i class="fa-solid fa-plus"></i>Change Icon',
				action: () => engine.changeIcon(card)
			},
			{
				type: 'spacer'
			},
			{
				type: 'title',
				text: 'Select Color'
			},
			{
				type: 'list',
				text: 'Select Color',
				action: (value) => engine.update(card, 'color', value),
				parameter: 'color',
				choices : BC.boards
			}
		]
	},
	2: {
		name: 'note',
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
				text: '<i class="fa-solid fa-toggle-off"></i>Reset Size',
				action: () => engine.resetSize(card)
			},
			{
				type: 'spacer'
			},
			{
				type: 'title',
				text: 'Select Color'
			},
			{
				type: 'list',
				text: 'Select Color',
				action: (value) => engine.update(card, 'color', value),
				parameter: 'color',
				choices : BC.list
			}
		]
	},
	3: {
		name: 'checklist',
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
				text: '<i class="fa-solid fa-toggle-off"></i>Reset Size',
				action: () => engine.resetSize(card)
			},
			{
				type: 'spacer'
			},
			{
				type: 'button',
				text: '<i class="fa-solid fa-plus"></i>New Item',
				action: () => engine.checklist.addRow(card)
			}
		]
	},
	4: {
		name: 'color',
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
			name: 'link',
			component: LinkCard,
			dropdown: true,
			resizable: true,
			rotatable: false,
			dropdown: (card, engine) => {
				var options = [];

				options.push({
					type: 'button',
					text: '<i class="fa-solid fa-toggle-off"></i>Reset Size',
					action: () => engine.resetSize(card)
				});

				// Pages only
				if (card.link_type == 0 && card.url !== ''){

					options.push({ type: 'spacer' });
					options.push({
						type: 'button',
						text: '<i class="fa-solid fa-toggle-off"></i>Toggle Image',
						action: () => engine.toggle(card, 'showImage'),
					})
					options.push({
						type: 'button',
						text: '<i class="fa-solid fa-toggle-off"></i>Toggle Description',
						action: () => engine.toggle(card, 'showDescription'),
					})
				}

				// Youtube
				if (card.link_type == 1) {
					options.push({
						type: 'button',
						text: '<i class="fa-solid fa-toggle-off"></i>Toggle Video',
						action: () => engine.links.toggleVideo(card),
					})
				}

				// For not empty only
				if (card.url !== '') {
					options.push({ type: 'spacer' });
					options.push({
						type: 'title',
						text: 'Select Color'
					})
					options.push({
						type: 'list',
						parameter: 'color',
						choices: BC.links,
						action: 'update',
					})
				}



				return options;
			}
		}

		// Emtpy case
		if (card.url === '') {
			return {
				...base,
				resizeMode: 'free',
				minWidth: 200,
				baseWidth: 410,
				maxWidth: 700,
				minHeight: 93,
				baseHeight: 'auto',
				maxHeight: 93
			}
		}

		// Youtube
		if (card.link_type == 1) {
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

	},
	6: card => {
		const base = {
			name: 'image',
			component: ImageCard,
			minWidth: 250,
			baseWidth: 250,
			maxWidth: 750,
			minHeight: 230,
			baseHeight: 230,
			maxHeight: 230,
		}

		if (card.filename) {
			return {
				...base,
				rotatable: true,
				resizable: true,
				resizeMode: 'ratio',
				ratio: (card) => card.meta?.ratio ?? 1,
				dropdown: (card, engine) => [
					{
						type: 'button',
						text: '<i class="fa-solid fa-toggle-off"></i>Reset Size',
						action: () => engine.resetSize(card)
					},
					{
						type: 'button',
						text: '<i class="fa-solid fa-toggle-off"></i>Reset Rotation',
						action: () => engine.resetRotation(card)
					},
				]
			}
		} else {
			return {
				...base,
				rotatable: false,
				resizable: false,
			}
		}
	},
	7: {
		name: 'heading',
	 	component: HeadingCard,
		resizable: true,
		resizeMode: 'ratio',
		minWidth: 150,
		baseWidth: 150,
		maxWidth: 400,
		minHeight: 47,
		baseHeight: 'auto',
		maxHeight: 300,
		rotatable: true,
		dropdown: (card, engine) => [
			{
				type: 'button',
				text: '<i class="fa-solid fa-toggle-off"></i>Reset Size',
				action: () => engine.resetSize(card)
			},
			{
				type: 'button',
				text: '<i class="fa-solid fa-toggle-off"></i>Reset Rotation',
				action: () => engine.resetRotation(card)
			},
			{
				type: 'spacer'
			},
			{
				type: 'title',
				text: 'Select Color'
			},
			{
				type: 'list',
				text: 'Select Color',
				action: (value) => engine.update(card, 'color', value),
				parameter: 'color',
				choices : BC.headings
			},
			{
				type: 'spacer'
			},
			{
				type: 'button',
				text: '<span class="dropdown-font f1">Jersey 10</span>',
				action: () => engine.update(card, 'family', 'f1'),
			},
			{
				type: 'button',
				text: '<span class="dropdown-font f2">Shadows Into Light</span>',
				action: () => engine.update(card, 'family', 'f2'),
			},
			{
				type: 'button',
				text: '<span class="dropdown-font f3">Knewave</span>',
				action: () => engine.update(card, 'family', 'f3'),
			},
			{
				type: 'button',
				text: '<span class="dropdown-font f4">Trade Winds</span>',
				action: () => engine.update(card, 'family', 'f4'),
			},
			{
				type: 'button',
				text: '<span class="dropdown-font f5">Bowlby One SC</span>',
				action: () => engine.update(card, 'family', 'f5'),
			},
			{
				type: 'button',
				text: '<span class="dropdown-font f6">Bungee</span>',
				action: () => engine.update(card, 'family', 'f6'),
			},
		]
	},
}
