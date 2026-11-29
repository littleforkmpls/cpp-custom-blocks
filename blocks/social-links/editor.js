(function (blocks, element, blockEditor, ServerSideRender) {
    const el = element.createElement;

    blocks.registerBlockType('cpp/social-links', {
        edit(props) {
            const blockProps = blockEditor.useBlockProps();

            return el(
                'div',
                blockProps,
                el(ServerSideRender, {
                    block: 'cpp/social-links',
                    attributes: props.attributes,
                })
            );
        },
        save() {
            return null;
        },
    });
})(wp.blocks, wp.element, wp.blockEditor, wp.serverSideRender);
