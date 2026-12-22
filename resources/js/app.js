// resources/js/app.js
// Vue is mounted only on the elements that actually contain Vue components ("islands"),
// so the server-rendered Blade content is never recompiled or re-rendered by Vue.
import { createApp, defineAsyncComponent } from 'vue';
import VueSweetalert2 from 'vue-sweetalert2';
import { showErrorSwal, showErrorSwalWithText, showSuccessSwal } from './swalHelper';

// Tag name -> lazily loaded component (each one becomes its own chunk)
const components = {
    'tariff-table': () => import('@/components/pages/TarifaTable.vue'),
    'consultation-form': () => import('@/components/pages/ConsultationForm.vue'),
    'booked-online-consultation': () => import('@/components/admin/BookedOnlineConsultation.vue'),
    'blog-category': () => import('@/components/admin/BlogCategory.vue'),
    'create-blog': () => import('@/components/admin/CreateBlog.vue'),
    'admin-blog-list': () => import('@/components/admin/AdminBlogList.vue'),
    'blog-list': () => import('@/components/pages/BlogList.vue'),
    'new-blog-list': () => import('@/components/pages/NewBlogList.vue'),
    'maternity-calculator': () => import('@/components/pages/MaternityCalculator.vue'),
    'blog-sidebar': () => import('@/components/pages/BlogListFilterAndSort.vue'),
};

// Components that use the date picker register it globally
const needsDatePicker = ['consultation-form', 'booked-online-consultation'];

// Loader (works with or without jQuery)
window.loader = function (on) {
    const el = document.getElementById('spinner');
    if (!el) return;
    el.classList.toggle('show', !!on);
};

async function mountIsland(tag, host) {
    // Wrap the component tag so its attributes are compiled as an in-DOM template
    const wrapper = document.createElement('div');
    wrapper.className = 'vue-island';
    host.parentNode.insertBefore(wrapper, host);
    wrapper.appendChild(host);

    // SweetAlert styles are only needed once a component is on the page (keeps them off the critical path)
    import('sweetalert2/dist/sweetalert2.min.css');

    const app = createApp({});
    app.component(tag, defineAsyncComponent(components[tag]));

    if (needsDatePicker.includes(tag)) {
        const [{ default: VueDatePicker }] = await Promise.all([
            import('@vuepic/vue-datepicker'),
            import('@vuepic/vue-datepicker/dist/main.css'),
        ]);
        app.component('VueDatePicker', VueDatePicker);
    }

    app.use(VueSweetalert2, { confirmButtonColor: '#0e2442', cancelButtonColor: '#0e2442' });
    app.config.globalProperties.$showErrorSwal = showErrorSwal;
    app.config.globalProperties.$showErrorSwalWithText = showErrorSwalWithText;
    app.config.globalProperties.$showSuccessSwal = showSuccessSwal;
    app.config.globalProperties.$user = window.user;

    app.mount(wrapper);
}

const pending = [];
Object.keys(components).forEach((tag) => {
    document.querySelectorAll(tag).forEach((host) => {
        // Skip tags nested inside another island (they belong to that component)
        if (host.parentElement && host.parentElement.closest('.vue-island')) return;
        pending.push(mountIsland(tag, host));
    });
});

if (pending.length) {
    Promise.all(pending).then(() => {
        // Re-run the light template helpers (reveal, carousels) for Vue-rendered markup
        const refresh = () => window.templateInit && window.templateInit();
        setTimeout(refresh, 150);
        setTimeout(refresh, 800);
    });
}
