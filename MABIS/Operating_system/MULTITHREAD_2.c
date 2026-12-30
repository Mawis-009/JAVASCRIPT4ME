// Multithreading
// Thread 1: Multiples of 2
// Thread 2: Multiples of 3
// Thread 3: Numbers 1 to 49

#include <stdio.h>
#include <pthread.h>
#include <unistd.h>

void *printMultiple2(void *arg) {
    int i;

    for (i = 1; i < 50; i++) {
        printf("Thread 1: %d\n", i * 2);
        sleep(1);
    }

    return NULL;
}

void *printMultiple3(void *arg) {
    int i;

    for (i = 1; i < 50; i++) {
        printf("Thread 2: %d\n", i * 3);
        sleep(1);
    }

    return NULL;
}

void *printNumbers(void *arg) {
    int i;

    for (i = 1; i < 50; i++) {
        printf("Thread 3: %d\n", i);
        sleep(1);
    }

    return NULL;
}

int main() {
    pthread_t thread1, thread2, thread3;

    pthread_create(&thread1, NULL, printMultiple2, NULL);
    pthread_create(&thread2, NULL, printMultiple3, NULL);
    pthread_create(&thread3, NULL, printNumbers, NULL);

    pthread_join(thread1, NULL);
    pthread_join(thread2, NULL);
    pthread_join(thread3, NULL);

    return 0;
}
