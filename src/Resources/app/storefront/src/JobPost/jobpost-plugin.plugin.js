import Plugin from 'src/plugin-system/plugin.class';

export default class JobPostPlugin extends Plugin {
    init() {
        console.log('JobPostPlugin initialized');
        window.addEventListener('scroll', this.onScroll.bind(this));
    }

    onScroll() {
        if ((window.innerHeight + window.pageYOffset) >= document.body.offsetHeight) {
            alert('Seems like there\'s nothing more to see here.');
        }
    }
}
