import { ref } from 'vue';

export type AccountRole = 'student' | 'admin';

export const selectedAuthRole = ref<AccountRole>('student');
