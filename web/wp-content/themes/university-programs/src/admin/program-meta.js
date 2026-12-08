import { render, useState } from '@wordpress/element';
import { Button, IconButton, TextControl, TextareaControl } from '@wordpress/components';
import apiFetch from '@wordpress/api-fetch';

const root = document.getElementById('university-program-meta-root');
const initial = window.universityProgramMeta || {};
let newSectionSequence = 0;

if (initial.nonce) {
	apiFetch.use(apiFetch.createNonceMiddleware(initial.nonce));
}

function createSection(section, index) {
	return {
		title: section.title || '',
		description: section.description || '',
		image: Number(section.image) || 0,
		imageUrl: section.image_url || '',
		clientId: `section-${index}-${Date.now()}`,
		expanded: index === 0
	};
}

function ProgramMeta() {
	const [academicYear, setAcademicYear] = useState(initial.academicYear || '');
	const [duration, setDuration] = useState(initial.duration || '');
	const [sections, setSections] = useState(() => (initial.contentSections || []).map(createSection));
	const [status, setStatus] = useState('');
	const [statusType, setStatusType] = useState('info');
	const [isSaving, setIsSaving] = useState(false);
	const [draggedSectionId, setDraggedSectionId] = useState(null);
	const [dropTargetId, setDropTargetId] = useState(null);

	const markUnsaved = () => {
		setStatus('Unsaved changes');
		setStatusType('info');
	};

	const updateSection = (index, updates) => {
		setSections((items) => items.map((item, itemIndex) =>
			itemIndex === index ? { ...item, ...updates } : item
		));
		markUnsaved();
	};

	const moveSection = (fromIndex, toIndex) => {
		if (toIndex < 0 || toIndex >= sections.length || fromIndex === toIndex) return;
		setSections((items) => {
			const next = [...items];
			const [section] = next.splice(fromIndex, 1);
			next.splice(toIndex, 0, section);
			return next;
		});
		markUnsaved();
	};

	const startDrag = (event, sectionId) => {
		event.dataTransfer.effectAllowed = 'move';
		event.dataTransfer.setData('text/plain', sectionId);
		setDraggedSectionId(sectionId);
	};

	const dropSection = (event, targetId) => {
		event.preventDefault();
		const draggedId = event.dataTransfer.getData('text/plain') || draggedSectionId;
		const fromIndex = sections.findIndex((section) => section.clientId === draggedId);
		const toIndex = sections.findIndex((section) => section.clientId === targetId);
		if (fromIndex >= 0 && toIndex >= 0) moveSection(fromIndex, toIndex);
		setDraggedSectionId(null);
		setDropTargetId(null);
	};

	const addSection = () => {
		if (sections.length >= 20) {
			setStatus('A programme can have no more than 20 content sections.');
			setStatusType('error');
			return;
		}
		setSections((items) => [
			...items,
			{
				title: '',
				description: '',
				image: 0,
				imageUrl: '',
				clientId: `section-new-${Date.now()}-${newSectionSequence++}`,
				expanded: true
			}
		]);
		markUnsaved();
	};

	const openMedia = (index) => {
		if (!window.wp || !window.wp.media) {
			setStatus('The media library is unavailable. Reload the editor and try again.');
			setStatusType('error');
			return;
		}
		const frame = window.wp.media({
			title: 'Select section image',
			button: { text: 'Use image' },
			library: { type: 'image' },
			multiple: false
		});
		frame.on('select', () => {
			const attachment = frame.state().get('selection').first().toJSON();
			if (!attachment.mime || !attachment.mime.startsWith('image/')) {
				setStatus('Choose an image file for this section.');
				setStatusType('error');
				return;
			}
			const imageUrl = attachment.sizes?.medium?.url || attachment.url;
			updateSection(index, { image: Number(attachment.id), imageUrl });
		});
		frame.open();
	};

	const validate = () => {
		if (academicYear && !/^\d{4}(?:[-/]\d{2,4})?$/.test(academicYear.trim())) {
			return 'Enter an academic year such as 2025-26.';
		}
		if (duration.length > 80) return 'Duration must be 80 characters or fewer.';
		if (sections.length > 20) return 'A programme can have no more than 20 content sections.';
		for (let index = 0; index < sections.length; index += 1) {
			const section = sections[index];
			if (!section.title.trim()) return `Enter a title for content section ${index + 1}.`;
			if (section.title.length > 160) return `The title for content section ${index + 1} must be 160 characters or fewer.`;
			if (!section.description.trim()) return `Enter a description for content section ${index + 1}.`;
			if (section.description.length > 5000) return `The description for content section ${index + 1} must be 5000 characters or fewer.`;
		}
		return '';
	};

	const save = async () => {
		if (!initial.postId) {
			setStatus('Save the program as a draft before saving its details.');
			setStatusType('error');
			return;
		}
		const validationError = validate();
		if (validationError) {
			setStatus(validationError);
			setStatusType('error');
			return;
		}

		setIsSaving(true);
		setStatus('Saving program details...');
		setStatusType('info');
		try {
			await apiFetch({
				path: initial.restPath,
				method: 'POST',
				data: {
					meta: {
						academic_year: academicYear.trim(),
						duration: duration.trim(),
						content_sections: sections.map(({ title, description, image }) => ({
							title,
							description,
							image: Number(image) || 0
						}))
					}
				}
			});
			setStatus('Program details saved.');
			setStatusType('success');
		} catch (error) {
			setStatus(error.message || 'Could not save program details.');
			setStatusType('error');
		} finally {
			setIsSaving(false);
		}
	};

	return (
		<div className="program-meta-panel">
			<div className="program-meta-intro">
				<span className="program-meta-eyebrow">Programme editor</span>
				<h2>Program information</h2>
				<p>Manage course details and the content sections shown on the programme page.</p>
			</div>

			<div className="program-meta-grid">
				<div className="program-meta-field">
					<TextControl
						label="Academic year"
						value={academicYear}
						onChange={(value) => {
							setAcademicYear(value);
							markUnsaved();
						}}
						placeholder="2025-26"
						maxLength={20}
					/>
				</div>
				<div className="program-meta-field">
					<TextControl
						label="Duration"
						value={duration}
						onChange={(value) => {
							setDuration(value);
							markUnsaved();
						}}
						placeholder="3 Years"
						maxLength={80}
					/>
				</div>
			</div>

			<div className="program-meta-heading">
				<div>
					<h3>Content sections</h3>
					<p>Add, reorder, and expand the sections shown on the programme page.</p>
				</div>
				<Button
					variant="primary"
					className="program-meta-add"
					onClick={addSection}
					disabled={sections.length >= 20}
				>
					Add section
				</Button>
			</div>

			{sections.length === 0 && (
				<p className="program-meta-empty">No content sections yet. Add one to start building this programme page.</p>
			)}

			<div className="program-meta-sections">
				{sections.map((section, index) => (
					<div
						className={[
							'program-section-card',
							section.expanded ? 'is-expanded' : '',
							draggedSectionId === section.clientId ? 'is-dragging' : '',
							dropTargetId === section.clientId ? 'is-drop-target' : ''
						].filter(Boolean).join(' ')}
						key={section.clientId}
						onDragOver={(event) => {
							event.preventDefault();
							setDropTargetId(section.clientId);
						}}
						onDrop={(event) => dropSection(event, section.clientId)}
					>
						<div className="program-section-header">
							<Button
								variant="tertiary"
								className="program-section-toggle"
								aria-expanded={section.expanded}
								onClick={() => setSections((items) => items.map((item, itemIndex) =>
									itemIndex === index ? { ...item, expanded: !item.expanded } : item
								))}
							>
								<span>{section.title || `Section ${index + 1}`}</span>
								<span className="program-section-state">{section.expanded ? 'Collapse' : 'Expand'}</span>
							</Button>
							<div className="program-section-actions">
								<button
									className="program-section-drag"
									type="button"
									draggable="true"
									aria-label={`Drag section ${index + 1} to reorder`}
									title="Drag to reorder"
									onDragStart={(event) => startDrag(event, section.clientId)}
									onDragEnd={() => {
										setDraggedSectionId(null);
										setDropTargetId(null);
									}}
								>
									<span aria-hidden="true">⋮⋮</span>
								</button>
								<IconButton
									icon="arrow-up-alt2"
									label="Move up"
									disabled={index === 0}
									onClick={() => moveSection(index, index - 1)}
								/>
								<IconButton
									icon="arrow-down-alt2"
									label="Move down"
									disabled={index === sections.length - 1}
									onClick={() => moveSection(index, index + 1)}
								/>
								<IconButton
									icon="trash"
									label="Remove section"
									onClick={() => {
										setSections((items) => items.filter((_, itemIndex) => itemIndex !== index));
										markUnsaved();
									}}
								/>
							</div>
						</div>

						{section.expanded && (
							<div className="program-section-fields">
								<div className="program-meta-field">
									<TextControl
										label="Section title"
										value={section.title}
										onChange={(value) => updateSection(index, { title: value })}
										maxLength={160}
									/>
								</div>
								<div className="program-meta-field">
									<TextareaControl
										label="Description"
										value={section.description}
										onChange={(value) => updateSection(index, { description: value })}
										rows={4}
										maxLength={5000}
									/>
								</div>
								<div className="program-meta-image-field">
									<span className="program-meta-label">Section image</span>
									{section.imageUrl && (
										<img className="program-meta-image-preview" src={section.imageUrl} alt={section.title || 'Selected section image'} />
									)}
									<div className="program-meta-image-actions">
										<Button variant="secondary" onClick={() => openMedia(index)}>
											{section.image ? 'Change image' : 'Choose image'}
										</Button>
										{section.image > 0 && (
											<Button variant="tertiary" onClick={() => updateSection(index, { image: 0, imageUrl: '' })}>
												Remove image
											</Button>
										)}
									</div>
								</div>
							</div>
						)}
					</div>
				))}
			</div>

			<div className="program-meta-save">
				<Button variant="primary" onClick={save} disabled={isSaving || !initial.postId}>
					{isSaving ? 'Saving...' : 'Save program details'}
				</Button>
				{!initial.postId && <span className="program-meta-hint">Save the program as a draft before saving its details.</span>}
				{status && <span className={`program-meta-status is-${statusType}`} role="status" aria-live="polite">{status}</span>}
			</div>
		</div>
	);
}

if (root) render(<ProgramMeta />, root);
