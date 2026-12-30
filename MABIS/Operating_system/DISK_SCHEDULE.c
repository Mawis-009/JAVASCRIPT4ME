#include <stdio.h>
#include <stdlib.h>
#include <math.h>

int main()
{
    int i, n, request[50], move = 0, current;

    printf("Enter the current position: ");
    scanf("%d", &current);

    printf("Enter the number of requests: ");
    scanf("%d", &n);

    printf("Enter the request order:\n");
    for (i = 0; i < n; i++)
    {
        scanf("%d", &request[i]);
    }

    move = move + abs(current - request[0]);
    printf("%d -> %d\n", current, request[0]);

    for (i = 1; i < n; i++)
    {
        move = move + abs(request[i] - request[i - 1]);
        printf("%d -> %d\n", request[i - 1], request[i]);
    }

    printf("\nTotal head movement = %d\n", move);

    return 0;
}
